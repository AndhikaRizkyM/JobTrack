<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('job_application_id')->nullable()->constrained()->onDelete('set null');
            $table->string('company_name');
            $table->string('position');
            $table->bigInteger('base_salary')->default(0);
            $table->bigInteger('allowances')->default(0);
            $table->string('work_system')->default('WFO'); // WFH, WFO, Hybrid
            $table->string('location')->nullable();
            $table->string('health_benefit')->nullable();
            $table->text('other_benefits')->nullable();
            $table->integer('rating_score')->default(80); // 1 - 100
            $table->string('status')->default('Pending'); // Pending, Accepted, Declined
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_offers');
    }
};
