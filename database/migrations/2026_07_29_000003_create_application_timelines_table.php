<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_timelines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_application_id')->constrained()->onDelete('cascade');
            $table->dateTime('date');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('source')->default('Manual'); // Manual, Email, WhatsApp, Phone, LinkedIn, Glints, Jobstreet, Other
            $table->string('attachment_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_timelines');
    }
};
