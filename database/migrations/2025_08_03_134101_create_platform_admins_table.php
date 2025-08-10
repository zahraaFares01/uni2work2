<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('platform_admins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('access_level', ['super_admin', 'content_admin', 'support_admin']);
            $table->timestamp('last_login')->nullable();
            $table->json('permissions')->nullable();
            $table->timestamps();
            
            $table->index(['access_level', 'last_login']);
        });
    }

    public function down()
    {
        Schema::table('platform_admins', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
        Schema::dropIfExists('platform_admins');
    }
};