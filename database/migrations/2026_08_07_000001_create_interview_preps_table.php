<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interview_preps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('job_application_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('interview_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('interviewer_name')->nullable();
            $table->string('interviewer_role')->nullable();
            $table->text('star_situation')->nullable();
            $table->text('star_task')->nullable();
            $table->text('star_action')->nullable();
            $table->text('star_result')->nullable();
            $table->text('technical_notes')->nullable();
            $table->text('questions_to_ask')->nullable();
            $table->json('checklist_items')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_preps');
    }
};
