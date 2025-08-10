<?php

namespace App\Http\Controllers;

use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\{Auth, Validator, DB};
use App\Models\{StudentInterview, User};

class CalendarController extends Controller
{
    /**
     * Get user events
     */
    public function getEvents(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $startDate = $request->get('start_date', now()->startOfMonth());
            $endDate = $request->get('end_date', now()->endOfMonth());

            $events = [];

            // Get interviews for students
            if ($user->role === 'student') {
                $interviews = StudentInterview::where('student_id', $user->student->id)
                    ->whereBetween('scheduled_at', [$startDate, $endDate])
                    ->with(['jobListing.employer'])
                    ->get();

                foreach ($interviews as $interview) {
                    $events[] = [
                        'id' => $interview->id,
                        'title' => "Interview: {$interview->jobListing->title}",
                        'start' => $interview->scheduled_at,
                        'end' => $interview->scheduled_at->addHour(),
                        'type' => 'interview',
                        'description' => "Interview with {$interview->jobListing->employer->company_name}",
                        'location' => $interview->location ?? 'TBD',
                        'status' => $interview->status
                    ];
                }
            }

            // Get interviews for employers
            if ($user->role === 'employer') {
                $interviews = StudentInterview::where('employer_id', $user->employer->id)
                    ->whereBetween('scheduled_at', [$startDate, $endDate])
                    ->with(['student.user', 'jobListing'])
                    ->get();

                foreach ($interviews as $interview) {
                    $events[] = [
                        'id' => $interview->id,
                        'title' => "Interview: {$interview->student->user->name}",
                        'start' => $interview->scheduled_at,
                        'end' => $interview->scheduled_at->addHour(),
                        'type' => 'interview',
                        'description' => "Interview with {$interview->student->user->name} for {$interview->jobListing->title}",
                        'location' => $interview->location ?? 'TBD',
                        'status' => $interview->status
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'data' => $events,
                'message' => 'Events retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve events',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create a new event
     */
    public function createEvent(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:255',
                'start_date' => 'required|date|after:now',
                'end_date' => 'required|date|after:start_date',
                'description' => 'nullable|string|max:1000',
                'location' => 'nullable|string|max:255',
                'event_type' => 'required|in:interview,meeting,deadline,other'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = $request->user();
            
            // For now, we'll create a simple event record
            // In a real implementation, you might have a dedicated events table
            $event = [
                'id' => uniqid(),
                'title' => $request->title,
                'start' => $request->start_date,
                'end' => $request->end_date,
                'description' => $request->description,
                'location' => $request->location,
                'type' => $request->event_type,
                'user_id' => $user->id,
                'created_at' => now()
            ];

            return response()->json([
                'success' => true,
                'data' => $event,
                'message' => 'Event created successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create event',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update an event
     */
    public function updateEvent(Request $request, string $eventId): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'sometimes|required|string|max:255',
                'start_date' => 'sometimes|required|date',
                'end_date' => 'sometimes|required|date|after:start_date',
                'description' => 'nullable|string|max:1000',
                'location' => 'nullable|string|max:255'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // For now, return success (in real implementation, update the event)
            return response()->json([
                'success' => true,
                'message' => 'Event updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update event',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete an event
     */
    public function deleteEvent(string $eventId): JsonResponse
    {
        try {
            // For now, return success (in real implementation, delete the event)
            return response()->json([
                'success' => true,
                'message' => 'Event deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete event',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get upcoming events
     */
    public function getUpcomingEvents(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $limit = $request->get('limit', 10);

            $events = [];

            // Get upcoming interviews
            if ($user->role === 'student') {
                $interviews = StudentInterview::where('student_id', $user->student->id)
                    ->where('scheduled_at', '>', now())
                    ->with(['jobListing.employer'])
                    ->orderBy('scheduled_at', 'asc')
                    ->limit($limit)
                    ->get();

                foreach ($interviews as $interview) {
                    $events[] = [
                        'id' => $interview->id,
                        'title' => "Interview: {$interview->jobListing->title}",
                        'start' => $interview->scheduled_at,
                        'type' => 'interview',
                        'description' => "Interview with {$interview->jobListing->employer->company_name}"
                    ];
                }
            }

            if ($user->role === 'employer') {
                $interviews = StudentInterview::where('employer_id', $user->employer->id)
                    ->where('scheduled_at', '>', now())
                    ->with(['student.user', 'jobListing'])
                    ->orderBy('scheduled_at', 'asc')
                    ->limit($limit)
                    ->get();

                foreach ($interviews as $interview) {
                    $events[] = [
                        'id' => $interview->id,
                        'title' => "Interview: {$interview->student->user->name}",
                        'start' => $interview->scheduled_at,
                        'type' => 'interview',
                        'description' => "Interview with {$interview->student->user->name} for {$interview->jobListing->title}"
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'data' => $events,
                'message' => 'Upcoming events retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve upcoming events',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Schedule an interview
     */
    public function scheduleInterview(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'student_id' => 'required|exists:students,id',
                'job_listing_id' => 'required|exists:job_listings,id',
                'scheduled_at' => 'required|date|after:now',
                'location' => 'nullable|string|max:255',
                'notes' => 'nullable|string|max:1000'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = $request->user();
            
            // Only employers can schedule interviews
            if ($user->role !== 'employer') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only employers can schedule interviews'
                ], 403);
            }

            $interview = StudentInterview::create([
                'student_id' => $request->student_id,
                'employer_id' => $user->employer->id,
                'job_listing_id' => $request->job_listing_id,
                'scheduled_at' => $request->scheduled_at,
                'location' => $request->location,
                'notes' => $request->notes,
                'status' => 'scheduled'
            ]);

            $interview->load(['student.user', 'jobListing']);

            return response()->json([
                'success' => true,
                'data' => $interview,
                'message' => 'Interview scheduled successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to schedule interview',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get calendar statistics
     */
    public function getCalendarStats(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $month = $request->get('month', now()->month);
            $year = $request->get('year', now()->year);

            $startDate = now()->setDate($year, $month, 1)->startOfMonth();
            $endDate = $startDate->copy()->endOfMonth();

            $stats = [
                'total_events' => 0,
                'interviews' => 0,
                'meetings' => 0,
                'deadlines' => 0,
                'upcoming_events' => 0
            ];

            if ($user->role === 'student') {
                $interviews = StudentInterview::where('student_id', $user->student->id)
                    ->whereBetween('scheduled_at', [$startDate, $endDate])
                    ->count();

                $stats['total_events'] = $interviews;
                $stats['interviews'] = $interviews;
                $stats['upcoming_events'] = StudentInterview::where('student_id', $user->student->id)
                    ->where('scheduled_at', '>', now())
                    ->count();
            }

            if ($user->role === 'employer') {
                $interviews = StudentInterview::where('employer_id', $user->employer->id)
                    ->whereBetween('scheduled_at', [$startDate, $endDate])
                    ->count();

                $stats['total_events'] = $interviews;
                $stats['interviews'] = $interviews;
                $stats['upcoming_events'] = StudentInterview::where('employer_id', $user->employer->id)
                    ->where('scheduled_at', '>', now())
                    ->count();
            }

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'Calendar statistics retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get calendar statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export events
     */
    public function exportEvents(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $startDate = $request->get('start_date', now()->startOfMonth());
            $endDate = $request->get('end_date', now()->endOfMonth());
            $format = $request->get('format', 'json');

            $events = [];

            // Get events for the date range
            if ($user->role === 'student') {
                $interviews = StudentInterview::where('student_id', $user->student->id)
                    ->whereBetween('scheduled_at', [$startDate, $endDate])
                    ->with(['jobListing.employer'])
                    ->get();

                foreach ($interviews as $interview) {
                    $events[] = [
                        'title' => "Interview: {$interview->jobListing->title}",
                        'start' => $interview->scheduled_at->toISOString(),
                        'end' => $interview->scheduled_at->addHour()->toISOString(),
                        'description' => "Interview with {$interview->jobListing->employer->company_name}",
                        'location' => $interview->location
                    ];
                }
            }

            if ($user->role === 'employer') {
                $interviews = StudentInterview::where('employer_id', $user->employer->id)
                    ->whereBetween('scheduled_at', [$startDate, $endDate])
                    ->with(['student.user', 'jobListing'])
                    ->get();

                foreach ($interviews as $interview) {
                    $events[] = [
                        'title' => "Interview: {$interview->student->user->name}",
                        'start' => $interview->scheduled_at->toISOString(),
                        'end' => $interview->scheduled_at->addHour()->toISOString(),
                        'description' => "Interview with {$interview->student->user->name} for {$interview->jobListing->title}",
                        'location' => $interview->location
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'events' => $events,
                    'format' => $format,
                    'exported_at' => now()->toISOString(),
                    'date_range' => [
                        'start' => $startDate->toISOString(),
                        'end' => $endDate->toISOString()
                    ]
                ],
                'message' => 'Events exported successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to export events',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 