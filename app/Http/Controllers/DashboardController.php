<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\Company;
use App\Models\Interview;
use App\Models\Reminder;
use App\Models\ApplicationTimeline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // 1. Auto-generate Follow-Up Reminders if Applied > 7 days without progress
        $sevenDaysAgo = Carbon::now()->subDays(7);
        $staleApplications = JobApplication::where('user_id', $userId)
            ->whereIn('status', ['Applied', 'HR Reviewed'])
            ->where('applied_date', '<=', $sevenDaysAgo)
            ->get();

        foreach ($staleApplications as $app) {
            Reminder::firstOrCreate(
                [
                    'user_id' => $userId,
                    'job_application_id' => $app->id,
                    'type' => 'Follow Up',
                ],
                [
                    'title' => 'Follow Up Lamaran: ' . $app->company->name,
                    'description' => 'Sudah 7+ hari sejak melamar posisi ' . $app->position . ' tanpa ada perkembangan.',
                    'reminder_date' => Carbon::now(),
                    'is_completed' => false,
                    'is_read' => false,
                ]
            );
        }

        // 2. Metrics & Counts
        $totalApplications = JobApplication::where('user_id', $userId)->count();
        $appliedCount = JobApplication::where('user_id', $userId)->where('status', 'Applied')->count();
        $interviewCount = JobApplication::where('user_id', $userId)->whereIn('status', ['Interview', 'User Interview', 'Final Interview'])->count();
        $offeringCount = JobApplication::where('user_id', $userId)->where('status', 'Offering')->count();
        $acceptedCount = JobApplication::where('user_id', $userId)->where('status', 'Accepted')->count();
        $rejectedCount = JobApplication::where('user_id', $userId)->where('status', 'Rejected')->count();

        // 3. Response Rate & Success Rate
        $respondedCount = JobApplication::where('user_id', $userId)
            ->whereNotIn('status', ['Wishlist', 'Applied'])
            ->count();
        $responseRate = $totalApplications > 0 ? round(($respondedCount / $totalApplications) * 100, 1) : 0;
        $successRate = $totalApplications > 0 ? round(($acceptedCount / $totalApplications) * 100, 1) : 0;

        // 4. Upcoming Interviews
        $upcomingInterviews = Interview::whereHas('jobApplication', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->where('interview_date', '>=', Carbon::now()->startOfDay())
        ->orderBy('interview_date', 'asc')
        ->with('jobApplication.company')
        ->take(5)
        ->get();

        // 5. Active Reminders
        $activeReminders = Reminder::where('user_id', $userId)
            ->where('is_completed', false)
            ->with('jobApplication.company')
            ->orderBy('reminder_date', 'asc')
            ->take(5)
            ->get();

        // 6. Recent Timelines / Activity
        $recentTimelines = ApplicationTimeline::whereHas('jobApplication', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->with('jobApplication.company')
        ->orderBy('date', 'desc')
        ->take(7)
        ->get();

        // 7. Monthly Chart Data (Last 6 Months)
        $monthlyLabels = [];
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthlyLabels[] = $month->format('M Y');
            $monthlyData[] = JobApplication::where('user_id', $userId)
                ->whereYear('applied_date', $month->year)
                ->whereMonth('applied_date', $month->month)
                ->count();
        }

        // 8. Source Breakdown Chart Data
        $sources = JobApplication::where('user_id', $userId)
            ->selectRaw('source, count(*) as count')
            ->groupBy('source')
            ->get();

        return view('dashboard', compact(
            'totalApplications',
            'appliedCount',
            'interviewCount',
            'offeringCount',
            'acceptedCount',
            'rejectedCount',
            'responseRate',
            'successRate',
            'upcomingInterviews',
            'activeReminders',
            'recentTimelines',
            'monthlyLabels',
            'monthlyData',
            'sources'
        ));
    }
}
