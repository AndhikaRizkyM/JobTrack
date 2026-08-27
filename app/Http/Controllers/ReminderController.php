<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use App\Models\JobApplication;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReminderController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $reminders = Reminder::where('user_id', $userId)
            ->with('jobApplication.company')
            ->orderBy('is_completed', 'asc')
            ->orderBy('reminder_date', 'asc')
            ->paginate(15);

        $companies = Company::where('user_id', $userId)->with('jobApplications')->orderBy('name', 'asc')->get();
        $applications = JobApplication::where('user_id', $userId)->with('company')->get();

        return view('reminders.index', compact('reminders', 'companies', 'applications'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_application_id' => 'nullable|exists:job_applications,id',
            'type' => 'required|string',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'reminder_date' => 'required|date',
        ]);

        Reminder::create([
            'user_id' => Auth::id(),
            'job_application_id' => $validated['job_application_id'] ?? null,
            'type' => $validated['type'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'reminder_date' => Carbon::parse($validated['reminder_date']),
            'is_completed' => false,
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Reminder berhasil dibuat!');
    }

    public function toggleComplete(Request $request, Reminder $reminder)
    {
        if ($reminder->user_id !== Auth::id()) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
            abort(403);
        }

        $reminder->update([
            'is_completed' => !$reminder->is_completed,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'is_completed' => $reminder->is_completed]);
        }

        return redirect()->back()->with('success', 'Status pengingat berhasil diperbarui!');
    }

    public function destroy(Reminder $reminder)
    {
        if ($reminder->user_id !== Auth::id()) {
            abort(403);
        }

        $reminder->delete();

        return redirect()->back()->with('success', 'Reminder berhasil dihapus!');
    }
}
