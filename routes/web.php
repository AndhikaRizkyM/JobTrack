<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\TimelineController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\GlobalSearchController;
use App\Http\Controllers\SmartDetectionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InterviewPrepController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\OfferComparisonController;
use App\Http\Controllers\MessageTemplateController;
use App\Http\Controllers\CoverLetterBuilderController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminMasterOptionController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $totalApplications = \App\Models\JobApplication::where('user_id', $user->id)->count();
        $interviewCount = \App\Models\JobApplication::where('user_id', $user->id)->whereIn('status', ['Interview', 'Wawancara', 'Wawancara User', 'Wawancara Akhir'])->count();
        $acceptedCount = \App\Models\JobApplication::where('user_id', $user->id)->whereIn('status', ['Accepted', 'Diterima'])->count();
        $responseRate = $totalApplications > 0 ? round(($interviewCount / $totalApplications) * 100) : 0;
        $successRate = $totalApplications > 0 ? round(($acceptedCount / $totalApplications) * 100) : 0;
        $recentApplications = \App\Models\JobApplication::where('user_id', $user->id)->with('company')->latest()->take(5)->get();
        $upcomingInterviews = \App\Models\Interview::whereHas('jobApplication', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('interview_date', '>=', now()->format('Y-m-d'))->orderBy('interview_date', 'asc')->take(4)->get();
        $pendingReminders = \App\Models\Reminder::where('user_id', $user->id)->where('is_completed', false)->orderBy('reminder_date', 'asc')->take(5)->get();

        return view('dashboard', compact('totalApplications', 'interviewCount', 'acceptedCount', 'responseRate', 'successRate', 'recentApplications', 'upcomingInterviews', 'pendingReminders'));
    })->name('dashboard');

    // Job Applications
    Route::get('/applications', [JobApplicationController::class, 'index'])->name('applications.index');
    Route::post('/applications', [JobApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications/{job_application}', [JobApplicationController::class, 'show'])->name('applications.show');
    Route::put('/applications/{job_application}', [JobApplicationController::class, 'update'])->name('applications.update');
    Route::delete('/applications/{job_application}', [JobApplicationController::class, 'destroy'])->name('applications.destroy');
    Route::post('/applications/{job_application}/update-status', [JobApplicationController::class, 'updateStatus'])->name('applications.update-status');

    // Companies
    Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
    Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
    Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show');
    Route::put('/companies/{company}', [CompanyController::class, 'update'])->name('companies.update');
    Route::delete('/companies/{company}', [CompanyController::class, 'destroy'])->name('companies.destroy');

    // Interviews & Calendar
    Route::get('/calendar', [InterviewController::class, 'index'])->name('calendar.index');
    Route::post('/interviews', [InterviewController::class, 'store'])->name('interviews.store');
    Route::put('/interviews/{interview}', [InterviewController::class, 'update'])->name('interviews.update');
    Route::delete('/interviews/{interview}', [InterviewController::class, 'destroy'])->name('interviews.destroy');
    Route::get('/interviews/{interview}/ics', [InterviewController::class, 'exportIcs'])->name('interviews.ics');

    // Reminders
    Route::get('/reminders', [ReminderController::class, 'index'])->name('reminders.index');
    Route::post('/reminders', [ReminderController::class, 'store'])->name('reminders.store');
    Route::post('/reminders/{reminder}/toggle', [ReminderController::class, 'toggleComplete'])->name('reminders.toggle');
    Route::delete('/reminders/{reminder}', [ReminderController::class, 'destroy'])->name('reminders.destroy');

    // Attachments / Files Repository
    Route::get('/files', [AttachmentController::class, 'index'])->name('files.index');
    Route::post('/attachments', [AttachmentController::class, 'store'])->name('attachments.store');
    Route::delete('/attachments/{attachment}', [AttachmentController::class, 'destroy'])->name('attachments.destroy');

    // Timeline & Analytics
    Route::get('/timeline', [TimelineController::class, 'index'])->name('timeline.index');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

    // Interview Prep Hub
    Route::get('/interview-prep', [InterviewPrepController::class, 'index'])->name('interview-prep.index');
    Route::post('/interview-prep', [InterviewPrepController::class, 'store'])->name('interview-prep.store');
    Route::put('/interview-prep/{interviewPrep}', [InterviewPrepController::class, 'update'])->name('interview-prep.update');
    Route::delete('/interview-prep/{interviewPrep}', [InterviewPrepController::class, 'destroy'])->name('interview-prep.destroy');

    // Minimalist Print Reports
    Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');

    // Offer Comparison Matrix & Salary Calculator
    Route::get('/offers', [OfferComparisonController::class, 'index'])->name('offers.index');
    Route::post('/offers', [OfferComparisonController::class, 'store'])->name('offers.store');
    Route::put('/offers/{jobOffer}', [OfferComparisonController::class, 'update'])->name('offers.update');
    Route::delete('/offers/{jobOffer}', [OfferComparisonController::class, 'destroy'])->name('offers.destroy');

    // HR Message Templates
    Route::get('/message-templates', [MessageTemplateController::class, 'index'])->name('message-templates.index');

    // Cover Letter Builder
    Route::get('/cover-letter-builder', [CoverLetterBuilderController::class, 'index'])->name('cover-letter-builder.index');
    Route::post('/cover-letter-builder/generate', [CoverLetterBuilderController::class, 'generate'])->name('cover-letter-builder.generate');
    Route::post('/cover-letter-builder/save', [CoverLetterBuilderController::class, 'saveToAttachment'])->name('cover-letter-builder.save');

    // Global Search & Smart Detection
    Route::get('/global-search', [GlobalSearchController::class, 'search'])->name('global-search');
    Route::get('/smart-detection/email-scan', [SmartDetectionController::class, 'scanEmail'])->name('smart-detection.email-scan');
    Route::post('/smart-detection/whatsapp', [SmartDetectionController::class, 'analyzeWhatsApp'])->name('smart-detection.whatsapp');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Universal Design System Showcase (Dapat diakses langsung tanpa login)
Route::get('/design-system', function () {
    return view('design_system.index');
})->name('design-system');

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Admin Users Management
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/toggle-admin', [AdminUserController::class, 'toggleAdmin'])->name('users.toggle-admin');

    // Admin Master Options
    Route::get('/master-options', [AdminMasterOptionController::class, 'index'])->name('master-options.index');
    Route::post('/master-options', [AdminMasterOptionController::class, 'store'])->name('master-options.store');
    Route::put('/master-options/{master_option}', [AdminMasterOptionController::class, 'update'])->name('master-options.update');
    Route::post('/master-options/{master_option}/move/{direction}', [AdminMasterOptionController::class, 'moveOrder'])->name('master-options.move');
    Route::delete('/master-options/{master_option}', [AdminMasterOptionController::class, 'destroy'])->name('master-options.destroy');
});

require __DIR__.'/auth.php';
