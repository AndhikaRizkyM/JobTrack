<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('position');
            $table->string('source')->default('LinkedIn');
            $table->string('job_url')->nullable();
            $table->string('job_type')->default('Full-time'); // Full-time, Part-time, Contract, Internship, Freelance
            $table->string('work_type')->default('On-site'); // On-site, Hybrid, Remote
            $table->string('salary_range')->nullable();
            $table->string('cv_version')->nullable();
            $table->text('cover_letter')->nullable();
            $table->date('applied_date');
            $table->date('deadline')->nullable();
            $table->string('status')->default('Applied'); 
            // Wishlist, Applied, HR Reviewed, Interview, Assessment, User Interview, Final Interview, Offering, Accepted, Rejected, Withdrawn
            $table->string('priority')->default('Medium'); // High, Medium, Low
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
