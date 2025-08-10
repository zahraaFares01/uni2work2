<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('university_admins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('university_id')->constrained()->cascadeOnDelete();
            $table->string('department');
            $table->string('position');
            $table->enum('access_level', ['super_admin', 'department_admin', 'read_only']);
            $table->timestamps();
            
            $table->index(['university_id', 'access_level']);
        });
    }

    public function down()
    {
        Schema::table('university_admins', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['university_id']);
        });
        Schema::dropIfExists('university_admins');
    }
};