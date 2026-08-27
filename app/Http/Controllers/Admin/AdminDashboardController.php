<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\JobApplication;
use App\Models\Company;
use App\Models\Interview;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalApplications = JobApplication::count();
        $totalCompanies = Company::count();
        $totalInterviews = Interview::count();

        $recentUsers = User::orderBy('created_at', 'desc')->take(5)->get();
        $recentApplications = JobApplication::with(['user', 'company'])->orderBy('created_at', 'desc')->take(7)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalApplications',
            'totalCompanies',
            'totalInterviews',
            'recentUsers',
            'recentApplications'
        ));
    }
}
