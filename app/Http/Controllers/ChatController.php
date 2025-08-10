<?php

namespace App\Http\Controllers;

use App\Models\{Message, User};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\{Auth, Validator};

class ChatController extends Controller
{
    /**
     * Get user conversations
     */
    public function getConversations(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $conversations = Message::where('sender_id', $user->id)
                ->orWhere('recipient_id', $user->id)
                ->with(['sender', 'recipient'])
                ->orderBy('created_at', 'desc')
                ->get()
                ->groupBy(function ($message) use ($user) {
                    return $message->sender_id === $user->id ? $message->recipient_id : $message->sender_id;
                });

            return response()->json([
                'success' => true,
                'data' => $conversations,
                'message' => 'Conversations retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve conversations',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get messages for a conversation
     */
    public function getMessages(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'recipient_id' => 'required|exists:users,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = $request->user();
            $recipientId = $request->recipient_id;

            $messages = Message::where(function ($query) use ($user, $recipientId) {
                $query->where('sender_id', $user->id)
                      ->where('recipient_id', $recipientId);
            })->orWhere(function ($query) use ($user, $recipientId) {
                $query->where('sender_id', $recipientId)
                      ->where('recipient_id', $user->id);
            })->with(['sender', 'recipient'])
              ->orderBy('created_at', 'asc')
              ->get();

            return response()->json([
                'success' => true,
                'data' => $messages,
                'message' => 'Messages retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve messages',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send a message
     */
    public function sendMessage(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'recipient_id' => 'required|exists:users,id',
                'content' => 'required|string|max:1000'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = $request->user();
            
            $message = Message::create([
                'sender_id' => $user->id,
                'recipient_id' => $request->recipient_id,
                'content' => $request->content,
                'message_type' => 'text'
            ]);

            $message->load(['sender', 'recipient']);

            return response()->json([
                'success' => true,
                'data' => $message,
                'message' => 'Message sent successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send message',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark messages as read
     */
    public function markAsRead(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'sender_id' => 'required|exists:users,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = $request->user();
            $senderId = $request->sender_id;

            Message::where('sender_id', $senderId)
                  ->where('recipient_id', $user->id)
                  ->where('is_read', false)
                  ->update(['is_read' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Messages marked as read'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark messages as read',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get unread message count
     */
    public function getUnreadCount(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $count = Message::where('recipient_id', $user->id)
                           ->where('is_read', false)
                           ->count();

            return response()->json([
                'success' => true,
                'data' => ['unread_count' => $count],
                'message' => 'Unread count retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get unread count',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search messages
     */
    public function searchMessages(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'query' => 'required|string|min:2'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = $request->user();
            $query = $request->query;

            $messages = Message::where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                  ->orWhere('recipient_id', $user->id);
            })->where('content', 'like', "%{$query}%")
              ->with(['sender', 'recipient'])
              ->orderBy('created_at', 'desc')
              ->get();

            return response()->json([
                'success' => true,
                'data' => $messages,
                'message' => 'Search completed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to search messages',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get chat statistics
     */
    public function getChatStats(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            
            $stats = [
                'total_messages' => Message::where('sender_id', $user->id)
                                          ->orWhere('recipient_id', $user->id)
                                          ->count(),
                'unread_messages' => Message::where('recipient_id', $user->id)
                                           ->where('is_read', false)
                                           ->count(),
                'conversations_count' => Message::where('sender_id', $user->id)
                                               ->orWhere('recipient_id', $user->id)
                                               ->distinct('sender_id', 'recipient_id')
                                               ->count()
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'Chat statistics retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get chat statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 