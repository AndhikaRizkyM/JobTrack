<?php

namespace App\Http\Controllers;

use App\Models\ApplicationTimeline;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TimelineController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $applicationId = $request->query('application_id');

        $query = ApplicationTimeline::whereHas('jobApplication', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->with('jobApplication.company');

        if ($applicationId) {
            $query->where('job_application_id', $applicationId);
        }

        $timelines = $query->orderBy('date', 'desc')->paginate(15);
        $applications = JobApplication::where('user_id', $userId)->with('company')->get();

        return view('timeline.index', compact('timelines', 'applications', 'applicationId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_application_id' => 'required|exists:job_applications,id',
            'date' => 'required|date',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'source' => 'required|string|max:255',
        ]);

        $app = JobApplication::where('user_id', Auth::id())->findOrFail($validated['job_application_id']);

        ApplicationTimeline::create([
            'job_application_id' => $app->id,
            'date' => Carbon::parse($validated['date']),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'source' => $validated['source'],
        ]);

        return redirect()->back()->with('success', 'Aktivitas timeline berhasil ditambahkan!');
    }

    public function destroy(ApplicationTimeline $timeline)
    {
        if ($timeline->jobApplication->user_id !== Auth::id()) {
            abort(403);
        }

        $timeline->delete();

        return redirect()->back()->with('success', 'Aktivitas timeline berhasil dihapus!');
    }
}
