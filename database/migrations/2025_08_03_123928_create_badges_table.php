<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// database/migrations/YYYY_MM_DD_create_badges_table.php
return new class extends Migration {
    public function up()
    {
        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('icon_url');
            $table->text('description');
            $table->enum('tier', ['bronze', 'silver', 'gold', 'platinum']);
            $table->json('criteria'); // {required_skills: [], min_gpa: 3.5}
            $table->unsignedInteger('xp_value'); // For gamification
            $table->boolean('is_secret')->default(false);
            $table->timestamps(6);
        });
    }

    public function down()
    {
        Schema::dropIfExists('badges');
    }
};
