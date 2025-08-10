<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Check if column doesn't exist before adding
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', [
                    'student',
                    'employer', 
                    'university_admin',
                    'platform_admin',
                    'super_admin'
                ])->default('student')->after('password');
            }
            
            // Add index if it doesn't exist
            if (!Schema::hasIndex('users', 'users_role_index')) {
                $table->index('role');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Only remove the index if it exists
            if (Schema::hasIndex('users', 'users_role_index')) {
                $table->dropIndex('users_role_index');
            }
            
            // Don't remove the column in down() to prevent data loss
            // $table->dropColumn('role');
        });
    }
};