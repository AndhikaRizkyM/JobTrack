<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_application_id')->constrained()->onDelete('cascade');
            $table->string('title')->nullable();
            $table->dateTime('interview_date');
            $table->string('location')->nullable();
            $table->string('interview_type')->default('Online'); // Online, Offline
            $table->string('interviewer')->nullable();
            $table->string('meeting_link')->nullable();
            $table->text('notes')->nullable();
            $table->string('result')->default('Scheduled'); // Scheduled, Passed, Failed, Rescheduled, Cancelled
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
