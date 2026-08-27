<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\JobApplication;
use App\Models\Interview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GlobalSearchController extends Controller
{
    public function search(Request $request)
    {
        $q = trim($request->query('q'));
        $userId = Auth::id();

        if (strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        $companies = Company::where('user_id', $userId)
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('industry', 'like', "%{$q}%");
            })
            ->take(5)
            ->get()
            ->map(function ($c) {
                return [
                    'category' => 'Perusahaan',
                    'title' => $c->name,
                    'subtitle' => $c->industry ?? 'Perusahaan',
                    'url' => route('companies.show', $c->id),
                    'icon' => 'building',
                ];
            });

        $applications = JobApplication::where('user_id', $userId)
            ->where(function ($query) use ($q) {
                $query->where('position', 'like', "%{$q}%")
                      ->orWhere('source', 'like', "%{$q}%")
                      ->orWhere('notes', 'like', "%{$q}%")
                      ->orWhereHas('company', function ($cq) use ($q) {
                          $cq->where('name', 'like', "%{$q}%");
                      });
            })
            ->with('company')
            ->take(5)
            ->get()
            ->map(function ($app) {
                return [
                    'category' => 'Lamaran',
                    'title' => $app->position,
                    'subtitle' => $app->company->name . ' • ' . $app->status,
                    'url' => route('applications.show', $app->id),
                    'icon' => 'briefcase',
                ];
            });

        $interviews = Interview::whereHas('jobApplication', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->where(function ($query) use ($q) {
            $query->where('title', 'like', "%{$q}%")
                  ->orWhere('interviewer', 'like', "%{$q}%")
                  ->orWhere('notes', 'like', "%{$q}%");
        })
        ->with('jobApplication.company')
        ->take(5)
        ->get()
        ->map(function ($inv) {
            return [
                'category' => 'Interview',
                'title' => $inv->title ?? ('Interview ' . $inv->jobApplication->company->name),
                'subtitle' => $inv->interview_date->format('d M Y H:i') . ' • ' . $inv->interview_type,
                'url' => route('applications.show', $inv->job_application_id),
                'icon' => 'calendar',
            ];
        });

        $results = array_merge($companies->toArray(), $applications->toArray(), $interviews->toArray());

        return response()->json(['results' => $results]);
    }
}
