<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_seekers', function (Blueprint $table) {
            $table->id();
            $table->string('district_name');
            $table->integer('total_seekers');
            $table->integer('male_seekers')->nullable();
            $table->integer('female_seekers')->nullable();
            $table->integer('registered_this_year')->nullable();
            $table->integer('placed_this_year')->nullable();
            $table->string('data_year')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_seekers');
    }
};