<?php

namespace App\Http\Controllers;

use App\Models\InterviewPrep;
use App\Models\JobApplication;
use App\Models\Interview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InterviewPrepController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        $preps = InterviewPrep::where('user_id', $userId)
            ->with(['jobApplication.company', 'interview'])
            ->latest()
            ->paginate(10);

        $applications = JobApplication::where('user_id', $userId)
            ->with('company')
            ->orderBy('applied_date', 'desc')
            ->get();

        $interviews = Interview::whereHas('jobApplication', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->with('jobApplication.company')->latest()->get();

        return view('interview_prep.index', compact('preps', 'applications', 'interviews'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'job_application_id' => 'nullable|exists:job_applications,id',
            'interview_id' => 'nullable|exists:interviews,id',
            'interviewer_name' => 'nullable|string|max:255',
            'interviewer_role' => 'nullable|string|max:255',
            'star_situation' => 'nullable|string',
            'star_task' => 'nullable|string',
            'star_action' => 'nullable|string',
            'star_result' => 'nullable|string',
            'technical_notes' => 'nullable|string',
            'questions_to_ask' => 'nullable|string',
            'checklist_items' => 'nullable|array',
        ]);

        // Default checklist H-1 jika kosong
        $defaultChecklist = [
            ['label' => 'Riset profil perusahaan & berita terkini', 'checked' => false],
            ['label' => 'Siapkan pakaian formal/rapi H-1', 'checked' => false],
            ['label' => 'Uji coba koneksi internet, mic, & webcam', 'checked' => false],
            ['label' => 'Cetak/siapkan file CV & Portofolio terbaru', 'checked' => false],
            ['label' => 'Siapkan 3 pertanyaan berkualitas untuk pewawancara', 'checked' => false],
        ];

        InterviewPrep::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'job_application_id' => $validated['job_application_id'] ?? null,
            'interview_id' => $validated['interview_id'] ?? null,
            'interviewer_name' => $validated['interviewer_name'] ?? null,
            'interviewer_role' => $validated['interviewer_role'] ?? null,
            'star_situation' => $validated['star_situation'] ?? null,
            'star_task' => $validated['star_task'] ?? null,
            'star_action' => $validated['star_action'] ?? null,
            'star_result' => $validated['star_result'] ?? null,
            'technical_notes' => $validated['technical_notes'] ?? null,
            'questions_to_ask' => $validated['questions_to_ask'] ?? null,
            'checklist_items' => $validated['checklist_items'] ?? $defaultChecklist,
        ]);

        return redirect()->back()->with('success', 'Catatan persiapan wawancara berhasil disimpan!');
    }

    public function update(Request $request, InterviewPrep $interviewPrep)
    {
        if ($interviewPrep->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'job_application_id' => 'nullable|exists:job_applications,id',
            'interview_id' => 'nullable|exists:interviews,id',
            'interviewer_name' => 'nullable|string|max:255',
            'interviewer_role' => 'nullable|string|max:255',
            'star_situation' => 'nullable|string',
            'star_task' => 'nullable|string',
            'star_action' => 'nullable|string',
            'star_result' => 'nullable|string',
            'technical_notes' => 'nullable|string',
            'questions_to_ask' => 'nullable|string',
            'checklist_items' => 'nullable|array',
        ]);

        $interviewPrep->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'prep' => $interviewPrep]);
        }

        return redirect()->back()->with('success', 'Catatan persiapan wawancara berhasil diperbarui!');
    }

    public function destroy(InterviewPrep $interviewPrep)
    {
        if ($interviewPrep->user_id !== Auth::id()) {
            abort(403);
        }

        $interviewPrep->delete();

        return redirect()->back()->with('success', 'Catatan persiapan berhasil dihapus!');
    }
}
