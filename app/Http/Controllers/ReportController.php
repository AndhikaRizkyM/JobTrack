<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function print(Request $request)
    {
        $userId = Auth::id();
        $user = Auth::user();

        $query = JobApplication::where('user_id', $userId)->with('company');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $applications = $query->orderBy('applied_date', 'desc')->get();

        $totalApplications = $applications->count();
        $interviewCount = $applications->whereIn('status', ['Interview', 'Wawancara', 'Wawancara User', 'Wawancara Akhir'])->count();
        $acceptedCount = $applications->whereIn('status', ['Accepted', 'Diterima'])->count();
        $rejectedCount = $applications->whereIn('status', ['Rejected', 'Ditolak'])->count();
        $inProgressCount = $totalApplications - ($acceptedCount + $rejectedCount);

        $responseRate = $totalApplications > 0 ? round(($interviewCount / $totalApplications) * 100) : 0;
        $successRate = $totalApplications > 0 ? round(($acceptedCount / $totalApplications) * 100) : 0;

        return view('reports.print', compact(
            'user',
            'applications',
            'totalApplications',
            'interviewCount',
            'acceptedCount',
            'rejectedCount',
            'inProgressCount',
            'responseRate',
            'successRate'
        ));
    }
}
