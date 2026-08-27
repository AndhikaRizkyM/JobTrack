<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\Company;
use App\Models\User;
use App\Models\ApplicationTimeline;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminApplicationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $query = JobApplication::with(['user', 'company']);

        if ($search) {
            $query->where('position', 'like', "%{$search}%")
                  ->orWhereHas('company', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        $companies = Company::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        $statuses = [
            'Wishlist', 'Applied', 'HR Reviewed', 'Interview', 'Assessment', 'User Interview', 'Final Interview', 'Offering', 'Accepted', 'Rejected', 'Withdrawn'
        ];

        return view('admin.applications.index', compact('applications', 'companies', 'users', 'statuses', 'search', 'status'));
    }

    public function update(Request $request, JobApplication $application)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'company_id' => 'required|exists:companies,id',
            'position' => 'required|string|max:255',
            'source' => 'required|string|max:255',
            'status' => 'required|string',
            'priority' => 'required|string',
            'applied_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $oldStatus = $application->status;
        $application->update($validated);

        if ($oldStatus !== $validated['status']) {
            ApplicationTimeline::create([
                'job_application_id' => $application->id,
                'date' => Carbon::now(),
                'title' => 'Admin Status Update: ' . $validated['status'],
                'description' => "Status diperbarui oleh Administrator dari '{$oldStatus}' ke '{$validated['status']}'",
                'source' => 'Manual',
            ]);
        }

        return redirect()->back()->with('success', 'Data lamaran berhasil diperbarui oleh Admin!');
    }

    public function destroy(JobApplication $application)
    {
        $application->delete();

        return redirect()->back()->with('success', 'Lamaran berhasil dihapus oleh Admin.');
    }
}
