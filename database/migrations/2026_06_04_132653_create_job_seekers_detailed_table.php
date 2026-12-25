<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_seekers_detailed', function (Blueprint $table) {
            $table->id();
            $table->string('district_name');
            $table->string('education_level');
            $table->integer('male_seekers');
            $table->integer('female_seekers');
            $table->integer('total_seekers');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_seekers_detailed');
    }
};