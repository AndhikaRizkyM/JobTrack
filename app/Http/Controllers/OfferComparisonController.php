<?php

namespace App\Http\Controllers;

use App\Models\JobOffer;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OfferComparisonController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $offers = JobOffer::where('user_id', $userId)
            ->with('jobApplication.company')
            ->latest()
            ->get();

        $applications = JobApplication::where('user_id', $userId)
            ->with('company')
            ->orderBy('applied_date', 'desc')
            ->get();

        return view('offers.index', compact('offers', 'applications'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_application_id' => 'nullable|exists:job_applications,id',
            'company_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'base_salary' => 'required|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'work_system' => 'required|string|in:WFH,WFO,Hybrid',
            'location' => 'nullable|string|max:255',
            'health_benefit' => 'nullable|string|max:255',
            'other_benefits' => 'nullable|string',
            'rating_score' => 'nullable|integer|min:1|max:100',
            'status' => 'nullable|string|in:Pending,Accepted,Declined',
            'notes' => 'nullable|string',
        ]);

        JobOffer::create([
            'user_id' => Auth::id(),
            'job_application_id' => $validated['job_application_id'] ?? null,
            'company_name' => $validated['company_name'],
            'position' => $validated['position'],
            'base_salary' => $validated['base_salary'],
            'allowances' => $validated['allowances'] ?? 0,
            'work_system' => $validated['work_system'],
            'location' => $validated['location'] ?? null,
            'health_benefit' => $validated['health_benefit'] ?? null,
            'other_benefits' => $validated['other_benefits'] ?? null,
            'rating_score' => $validated['rating_score'] ?? 80,
            'status' => $validated['status'] ?? 'Pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Penawaran kerja berhasil ditambahkan ke matriks!');
    }

    public function update(Request $request, JobOffer $jobOffer)
    {
        if ($jobOffer->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'job_application_id' => 'nullable|exists:job_applications,id',
            'company_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'base_salary' => 'required|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'work_system' => 'required|string|in:WFH,WFO,Hybrid',
            'location' => 'nullable|string|max:255',
            'health_benefit' => 'nullable|string|max:255',
            'other_benefits' => 'nullable|string',
            'rating_score' => 'nullable|integer|min:1|max:100',
            'status' => 'nullable|string|in:Pending,Accepted,Declined',
            'notes' => 'nullable|string',
        ]);

        $jobOffer->update($validated);

        return redirect()->back()->with('success', 'Penawaran kerja berhasil diperbarui!');
    }

    public function destroy(JobOffer $jobOffer)
    {
        if ($jobOffer->user_id !== Auth::id()) {
            abort(403);
        }

        $jobOffer->delete();

        return redirect()->back()->with('success', 'Penawaran kerja berhasil dihapus dari matriks!');
    }
}
