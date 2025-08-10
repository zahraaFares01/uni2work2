<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('student_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('badge_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->json('evidence_urls')->nullable();
            $table->timestamp('awarded_at')->useCurrent();
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
            
            $table->index(['student_id', 'awarded_at']);
        });
    }

    public function down()
    {
        Schema::table('student_achievements', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['badge_id']);
        });
        Schema::dropIfExists('student_achievements');
    }
};