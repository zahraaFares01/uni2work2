<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('skill_trends', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('demand_score');
            $table->string('region');
            $table->string('industry');
            $table->date('trend_date');
            $table->json('supporting_data')->nullable();
            $table->timestamps();
            
            $table->index(['skill_id', 'trend_date']);
            $table->index(['region', 'industry']);
        });
    }

    public function down()
    {
        Schema::table('skill_trends', function (Blueprint $table) {
            $table->dropForeign(['skill_id']);
        });
        Schema::dropIfExists('skill_trends');
    }
};