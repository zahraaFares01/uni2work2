<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('roadmap_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('roadmap_id')->constrained()->cascadeOnDelete();
            $table->enum('step_type', ['course', 'skill', 'application', 'project']);
            $table->string('title');
            $table->text('description');
            $table->nullableMorphs('related');
            $table->date('due_date')->nullable();
            $table->boolean('completed')->default(false);
            $table->timestamps();
            
            $table->index(['roadmap_id', 'step_type']);
        });
    }

    public function down()
    {
        Schema::table('roadmap_steps', function (Blueprint $table) {
            $table->dropForeign(['roadmap_id']);
            $table->dropMorphs('related');
        });
        Schema::dropIfExists('roadmap_steps');
    }
};