<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\Company;
use App\Models\Interview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $totalApplications = JobApplication::where('user_id', $userId)->count();
        $totalInterviews = Interview::whereHas('jobApplication', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->count();
        $totalRejected = JobApplication::where('user_id', $userId)->whereIn('status', ['Rejected', 'Ditolak'])->count();
        $totalAccepted = JobApplication::where('user_id', $userId)->whereIn('status', ['Accepted', 'Diterima'])->count();

        $successRate = $totalApplications > 0 ? round(($totalAccepted / $totalApplications) * 100, 1) : 0;
        $offerRate = $successRate;
        $interviewRate = $totalApplications > 0 ? round(($totalInterviews / $totalApplications) * 100, 1) : 0;
        $responseRate = $totalApplications > 0 ? round((($totalApplications - JobApplication::where('user_id', $userId)->whereIn('status', ['Incaran', 'Wishlist', 'Dilamar', 'Applied'])->count()) / $totalApplications) * 100, 1) : 0;

        // Status Counts
        $statusCounts = JobApplication::where('user_id', $userId)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // Source Counts
        $sourceCounts = JobApplication::where('user_id', $userId)
            ->select('source', DB::raw('count(*) as total'))
            ->groupBy('source')
            ->pluck('total', 'source')
            ->toArray();

        // Platform Breakdown
        $platformStats = JobApplication::where('user_id', $userId)
            ->select('source', DB::raw('count(*) as count'))
            ->groupBy('source')
            ->orderBy('count', 'desc')
            ->get();

        // Top Positions Applied
        $positionStats = JobApplication::where('user_id', $userId)
            ->select('position', DB::raw('count(*) as count'))
            ->groupBy('position')
            ->orderBy('count', 'desc')
            ->take(5)
            ->get();

        // Industry Breakdown
        $industryStats = Company::where('user_id', $userId)
            ->withCount('jobApplications')
            ->get()
            ->groupBy('industry')
            ->map(function ($group) {
                return $group->sum('job_applications_count');
            });

        // Status Funnel
        $statusFunnel = [
            'Wishlist' => JobApplication::where('user_id', $userId)->whereIn('status', ['Wishlist', 'Incaran'])->count(),
            'Applied' => JobApplication::where('user_id', $userId)->whereIn('status', ['Applied', 'Dilamar'])->count(),
            'HR Reviewed' => JobApplication::where('user_id', $userId)->whereIn('status', ['HR Reviewed', 'Peninjauan HR'])->count(),
            'Interview' => JobApplication::where('user_id', $userId)->whereIn('status', ['Interview', 'Wawancara', 'User Interview', 'Final Interview'])->count(),
            'Assessment' => JobApplication::where('user_id', $userId)->whereIn('status', ['Assessment', 'Asesmen Teknis'])->count(),
            'Offering' => JobApplication::where('user_id', $userId)->whereIn('status', ['Offering', 'Penawaran Kerja'])->count(),
            'Accepted' => $totalAccepted,
            'Rejected' => $totalRejected,
        ];

        return view('analytics.index', compact(
            'totalApplications',
            'totalInterviews',
            'totalRejected',
            'totalAccepted',
            'successRate',
            'offerRate',
            'interviewRate',
            'responseRate',
            'statusCounts',
            'sourceCounts',
            'platformStats',
            'positionStats',
            'industryStats',
            'statusFunnel'
        ));
    }
}
