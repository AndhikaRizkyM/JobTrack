<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\Company;
use App\Models\MasterOption;
use App\Models\ApplicationTimeline;
use App\Models\Interview;
use App\Models\Reminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class JobApplicationController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $view = $request->query('view', 'kanban'); // table, grid, kanban
        $status = $request->query('status');
        $priority = $request->query('priority');
        $search = $request->query('search');

        $query = JobApplication::where('user_id', $userId)
            ->with(['company', 'interviews', 'timelines']);

        $statusMap = [
            'Incaran' => ['Incaran', 'Wishlist'],
            'Wishlist' => ['Incaran', 'Wishlist'],
            'Dilamar' => ['Dilamar', 'Applied'],
            'Applied' => ['Dilamar', 'Applied'],
            'Peninjauan HR' => ['Peninjauan HR', 'HR Reviewed'],
            'HR Reviewed' => ['Peninjauan HR', 'HR Reviewed'],
            'Wawancara' => ['Wawancara', 'Interview'],
            'Interview' => ['Wawancara', 'Interview'],
            'Wawancara User' => ['Wawancara User', 'User Interview'],
            'User Interview' => ['Wawancara User', 'User Interview'],
            'Wawancara Akhir' => ['Wawancara Akhir', 'Final Interview'],
            'Final Interview' => ['Wawancara Akhir', 'Final Interview'],
            'Asesmen Teknis' => ['Asesmen Teknis', 'Assessment'],
            'Assessment' => ['Asesmen Teknis', 'Assessment'],
            'Penawaran Kerja' => ['Penawaran Kerja', 'Offering'],
            'Offering' => ['Penawaran Kerja', 'Offering'],
            'Diterima' => ['Diterima', 'Accepted'],
            'Accepted' => ['Diterima', 'Accepted'],
            'Ditolak' => ['Ditolak', 'Rejected'],
            'Rejected' => ['Ditolak', 'Rejected'],
            'Dibatalkan' => ['Dibatalkan', 'Withdrawn'],
            'Withdrawn' => ['Dibatalkan', 'Withdrawn'],
        ];

        if ($status) {
            if (isset($statusMap[$status])) {
                $query->whereIn('status', $statusMap[$status]);
            } else {
                $query->where('status', $status);
            }
        }

        if ($priority) {
            $priorityMap = [
                'Tinggi' => ['Tinggi', 'High'],
                'High' => ['Tinggi', 'High'],
                'Sedang' => ['Sedang', 'Medium'],
                'Medium' => ['Sedang', 'Medium'],
                'Rendah' => ['Rendah', 'Low'],
                'Low' => ['Rendah', 'Low'],
            ];

            if (isset($priorityMap[$priority])) {
                $query->whereIn('priority', $priorityMap[$priority]);
            } else {
                $query->where('priority', $priority);
            }
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('position', 'like', "%{$search}%")
                  ->orWhereHas('company', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $applications = $query->orderBy('updated_at', 'desc')->get();
        $companies = Company::where('user_id', $userId)->orderBy('name', 'asc')->get();

        $defaultStatuses = [
            'Incaran',
            'Dilamar',
            'Peninjauan HR',
            'Wawancara',
            'Asesmen Teknis',
            'Penawaran Kerja',
            'Diterima',
            'Ditolak'
        ];

        $statuses = MasterOption::getByCategory('status', $defaultStatuses);
        $masterStatusOptions = MasterOption::where('category', 'status')->where('is_active', true)->orderBy('sort_order', 'asc')->get();

        if ($view === 'kanban') {
            $kanbanData = [];
            foreach ($statuses as $st) {
                $kanbanData[$st] = $applications->filter(function ($app) use ($st, $statusMap) {
                    if ($app->status === $st) {
                        return true;
                    }
                    if (isset($statusMap[$st])) {
                        return in_array($app->status, $statusMap[$st]);
                    }
                    return false;
                });
            }
            return view('applications.index', compact('applications', 'kanbanData', 'companies', 'statuses', 'masterStatusOptions', 'view', 'search', 'status', 'priority'));
        }

        return view('applications.index', compact('applications', 'companies', 'statuses', 'masterStatusOptions', 'view', 'search', 'status', 'priority'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required_without:new_company_name',
            'new_company_name' => 'nullable|string|max:255',
            'new_company_industry' => 'nullable|string|max:255',
            'position' => 'required|string|max:255',
            'source' => 'required|string|max:255',
            'job_url' => 'nullable|url',
            'job_type' => 'required|string',
            'work_type' => 'required|string',
            'salary_range' => 'nullable|string',
            'cv_version' => 'nullable|string',
            'cover_letter' => 'nullable|string',
            'applied_date' => 'required|date',
            'deadline' => 'nullable|date',
            'status' => 'required|string',
            'priority' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $userId = Auth::id();

        if (($request->company_id === 'NEW' || empty($request->company_id)) && !empty($request->new_company_name)) {
            $company = Company::create([
                'user_id' => $userId,
                'name' => $request->new_company_name,
                'industry' => $request->new_company_industry ?? 'Teknologi',
            ]);
            $companyId = $company->id;
        } else {
            $companyId = $request->company_id;
        }

        $sourceValue = $validated['source'];
        if (!empty($request->new_source_name)) {
            $customSource = trim($request->new_source_name);
            $maxSort = MasterOption::where('category', 'source')->max('sort_order') ?? 0;
            MasterOption::firstOrCreate(
                ['category' => 'source', 'name' => $customSource],
                ['sort_order' => $maxSort + 1, 'is_active' => true]
            );
            $sourceValue = $customSource;
        }

        $application = JobApplication::create([
            'user_id' => $userId,
            'company_id' => $companyId,
            'position' => $validated['position'],
            'source' => $sourceValue,
            'job_url' => $validated['job_url'] ?? null,
            'job_type' => $validated['job_type'],
            'work_type' => $validated['work_type'],
            'salary_range' => $validated['salary_range'] ?? null,
            'cv_version' => $validated['cv_version'] ?? null,
            'cover_letter' => $validated['cover_letter'] ?? null,
            'applied_date' => $validated['applied_date'],
            'deadline' => $validated['deadline'] ?? null,
            'status' => $validated['status'],
            'priority' => $validated['priority'],
            'notes' => $validated['notes'] ?? null,
        ]);

        // Auto-create initial timeline entry
        ApplicationTimeline::create([
            'job_application_id' => $application->id,
            'date' => Carbon::parse($validated['applied_date']),
            'title' => 'Melamar via ' . $sourceValue,
            'description' => 'Mengirimkan berkas lamaran pekerjaan.',
            'source' => $sourceValue,
        ]);

        return redirect()->route('applications.show', $application->id)
            ->with('success', 'Lamaran pekerjaan berhasil ditambahkan!');
    }

    public function show(JobApplication $jobApplication)
    {
        if ($jobApplication->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403);
        }

        $jobApplication->load(['company', 'interviews', 'timelines' => function($q) {
            $q->orderBy('date', 'desc');
        }, 'attachments', 'reminders']);

        return view('applications.show', ['application' => $jobApplication]);
    }

    public function update(Request $request, JobApplication $jobApplication)
    {
        if ($jobApplication->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403);
        }

        if ($request->filled('meeting_link')) {
            $link = trim($request->meeting_link);
            if (!preg_match("~^(?:f|ht)tps?://~i", $link)) {
                $request->merge(['meeting_link' => 'https://' . $link]);
            }
        }
        if ($request->filled('job_url')) {
            $url = trim($request->job_url);
            if (!preg_match("~^(?:f|ht)tps?://~i", $url)) {
                $request->merge(['job_url' => 'https://' . $url]);
            }
        }

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'position' => 'required|string|max:255',
            'source' => 'required|string|max:255',
            'job_url' => 'nullable|string',
            'job_type' => 'required|string',
            'work_type' => 'required|string',
            'salary_range' => 'nullable|string',
            'cv_version' => 'nullable|string',
            'cover_letter' => 'nullable|string',
            'applied_date' => 'required|date',
            'deadline' => 'nullable|date',
            'status' => 'required|string',
            'priority' => 'required|string',
            'notes' => 'nullable|string',
            'interview_title' => 'nullable|string|max:255',
            'interview_date' => 'nullable|date',
            'interview_time' => 'nullable|string',
            'interview_type' => 'nullable|string',
            'meeting_link' => 'nullable|string',
        ]);

        $oldStatus = $jobApplication->status;

        $sourceValue = $validated['source'];
        if (!empty($request->new_source_name)) {
            $customSource = trim($request->new_source_name);
            $maxSort = MasterOption::where('category', 'source')->max('sort_order') ?? 0;
            MasterOption::firstOrCreate(
                ['category' => 'source', 'name' => $customSource],
                ['sort_order' => $maxSort + 1, 'is_active' => true]
            );
            $sourceValue = $customSource;
        }

        $jobApplication->update([
            'company_id' => $validated['company_id'],
            'position' => $validated['position'],
            'source' => $sourceValue,
            'job_url' => $validated['job_url'] ?? null,
            'job_type' => $validated['job_type'],
            'work_type' => $validated['work_type'],
            'salary_range' => $validated['salary_range'] ?? null,
            'cv_version' => $validated['cv_version'] ?? null,
            'cover_letter' => $validated['cover_letter'] ?? null,
            'applied_date' => $validated['applied_date'],
            'deadline' => $validated['deadline'] ?? null,
            'status' => $validated['status'],
            'priority' => $validated['priority'],
            'notes' => $validated['notes'] ?? null,
        ]);

        // Process interview schedule & meeting link update if provided
        if (!empty($validated['interview_date'])) {
            $timeStr = $validated['interview_time'] ?? '10:00';
            $datetime = Carbon::parse($validated['interview_date'] . ' ' . $timeStr);
            $invTitle = $validated['interview_title'] ?? ('Wawancara ' . ($validated['interview_type'] ?? 'Virtual'));
            $invType = $validated['interview_type'] ?? 'Online / Virtual';
            $meetLink = $validated['meeting_link'] ?? null;

            $existingInterview = Interview::where('job_application_id', $jobApplication->id)->orderBy('interview_date', 'desc')->first();

            if ($existingInterview) {
                $existingInterview->update([
                    'title' => $invTitle,
                    'interview_date' => $datetime,
                    'interview_type' => $invType,
                    'meeting_link' => $meetLink,
                ]);
            } else {
                Interview::create([
                    'job_application_id' => $jobApplication->id,
                    'title' => $invTitle,
                    'interview_date' => $datetime,
                    'interview_type' => $invType,
                    'meeting_link' => $meetLink,
                ]);
            }

            // Sync Timeline for interview update
            ApplicationTimeline::create([
                'job_application_id' => $jobApplication->id,
                'date' => $datetime,
                'title' => 'Jadwal Wawancara Diperbarui: ' . $invTitle,
                'description' => "Jadwal pada {$datetime->format('d M Y H:i')} WIB (" . ($meetLink ? "Link: {$meetLink}" : $invType) . ").",
                'source' => 'Pembaruan Data Lamaran',
            ]);

            // Sync Reminder H-1
            Reminder::updateOrCreate(
                [
                    'job_application_id' => $jobApplication->id,
                    'type' => 'Interview',
                ],
                [
                    'user_id' => Auth::id(),
                    'title' => 'Persiapan Wawancara: ' . $jobApplication->company->name,
                    'description' => "Pengingat H-1 Wawancara ({$invTitle}) untuk posisi {$jobApplication->position}.",
                    'reminder_date' => $datetime->copy()->subDay(),
                    'is_completed' => false,
                ]
            );
        }

        if ($oldStatus !== $validated['status']) {
            ApplicationTimeline::create([
                'job_application_id' => $jobApplication->id,
                'date' => now(),
                'title' => 'Status: ' . $validated['status'],
                'description' => "Status lamaran diperbarui dari {$oldStatus} menjadi {$validated['status']}.",
                'source' => 'Update Manual',
            ]);
        }

        return redirect()->back()
            ->with('success', 'Data lamaran pekerjaan & jadwal wawancara berhasil diperbarui!');
    }

    public function destroy(JobApplication $jobApplication)
    {
        if ($jobApplication->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403);
        }

        $jobApplication->delete();

        return redirect()->route('applications.index')
            ->with('success', 'Lamaran pekerjaan berhasil dihapus.');
    }

    public function updateStatus(Request $request, JobApplication $jobApplication)
    {
        if ($jobApplication->user_id !== Auth::id() && !Auth::user()->is_admin) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'status' => 'required|string',
        ]);

        $oldStatus = $jobApplication->status;
        $newStatus = $request->status;

        $jobApplication->update(['status' => $newStatus]);

        if ($oldStatus !== $newStatus) {
            ApplicationTimeline::create([
                'job_application_id' => $jobApplication->id,
                'date' => now(),
                'title' => 'Status: ' . $newStatus,
                'description' => "Status lamaran diperbarui dari {$oldStatus} menjadi {$newStatus}.",
                'source' => 'Update Cepat',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diperbarui',
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
        ]);
    }
}
