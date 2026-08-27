<?php

namespace App\Http\Controllers;

use App\Models\Interview;
use App\Models\JobApplication;
use App\Models\Reminder;
use App\Models\ApplicationTimeline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class InterviewController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $interviews = Interview::whereHas('jobApplication', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->with('jobApplication.company')->orderBy('interview_date', 'asc')->get();

        $events = $interviews->map(function ($inv) {
            return [
                'id' => $inv->id,
                'title' => $inv->jobApplication->company->name . ' - ' . $inv->title,
                'start' => $inv->interview_date->format('Y-m-d\TH:i:s'),
                'url' => route('applications.show', $inv->job_application_id),
                'backgroundColor' => '#2563EB',
                'borderColor' => '#1D4ED8',
            ];
        });

        $applications = JobApplication::where('user_id', $userId)->with('company')->get();

        return view('calendar.index', compact('interviews', 'events', 'applications'));
    }

    public function store(Request $request)
    {
        if ($request->filled('meeting_link')) {
            $link = trim($request->meeting_link);
            if (!preg_match("~^(?:f|ht)tps?://~i", $link)) {
                $request->merge(['meeting_link' => 'https://' . $link]);
            }
        }

        $validated = $request->validate([
            'job_application_id' => 'required|exists:job_applications,id',
            'title' => 'nullable|string|max:255',
            'interview_date' => 'required|date',
            'interview_time' => 'required',
            'interview_type' => 'required|string',
            'interviewer' => 'nullable|string|max:255',
            'location' => 'nullable|string',
            'meeting_link' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $app = JobApplication::findOrFail($validated['job_application_id']);
        if ($app->user_id !== Auth::id()) {
            abort(403);
        }

        $datetime = Carbon::parse($validated['interview_date'] . ' ' . $validated['interview_time']);
        $title = $validated['title'] ?? 'Wawancara ' . $validated['interview_type'];

        $interview = Interview::create([
            'job_application_id' => $app->id,
            'title' => $title,
            'interview_date' => $datetime,
            'interview_type' => $validated['interview_type'],
            'interviewer' => $validated['interviewer'] ?? null,
            'location' => $validated['location'] ?? null,
            'meeting_link' => $validated['meeting_link'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Auto update application status to 'Wawancara' if it's currently at an earlier stage
        if (in_array($app->status, ['Incaran', 'Dilamar', 'Peninjauan HR'])) {
            $app->update(['status' => 'Wawancara']);
        }

        // Auto create timeline entry
        ApplicationTimeline::create([
            'job_application_id' => $app->id,
            'date' => $datetime,
            'title' => 'Jadwal Wawancara: ' . $title,
            'description' => "Wawancara dijadwalkan pada {$datetime->format('d M Y H:i')} WIB ({$validated['interview_type']}).",
            'source' => 'Kalender System',
        ]);

        // Auto create reminder 1 day before
        Reminder::create([
            'user_id' => Auth::id(),
            'job_application_id' => $app->id,
            'type' => 'Interview',
            'title' => 'Persiapan Wawancara: ' . $app->company->name,
            'description' => "Pengingat H-1 Wawancara untuk posisi {$app->position}.",
            'reminder_date' => $datetime->copy()->subDay(),
            'is_completed' => false,
        ]);

        return redirect()->route('calendar.index')
            ->with('success', 'Jadwal wawancara berhasil ditambahkan!');
    }

    public function update(Request $request, Interview $interview)
    {
        if ($interview->jobApplication->user_id !== Auth::id()) {
            abort(403);
        }

        if ($request->filled('meeting_link')) {
            $link = trim($request->meeting_link);
            if (!preg_match("~^(?:f|ht)tps?://~i", $link)) {
                $request->merge(['meeting_link' => 'https://' . $link]);
            }
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'interview_date' => 'required|date',
            'interview_time' => 'required',
            'interview_type' => 'required|string',
            'interviewer' => 'nullable|string|max:255',
            'meeting_link' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $datetime = Carbon::parse($validated['interview_date'] . ' ' . $validated['interview_time']);

        $interview->update([
            'title' => $validated['title'],
            'interview_date' => $datetime,
            'interview_type' => $validated['interview_type'],
            'interviewer' => $validated['interviewer'] ?? null,
            'meeting_link' => $validated['meeting_link'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Jadwal wawancara berhasil diperbarui!');
    }

    public function destroy(Interview $interview)
    {
        if ($interview->jobApplication->user_id !== Auth::id()) {
            abort(403);
        }

        $interview->delete();

        return redirect()->back()->with('success', 'Jadwal wawancara berhasil dihapus.');
    }

    public function exportIcs(Interview $interview)
    {
        if ($interview->jobApplication->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403);
        }

        $summary = $interview->jobApplication->company->name . ' - ' . $interview->title;
        $description = "Wawancara untuk posisi {$interview->jobApplication->position}.";
        if ($interview->meeting_link) {
            $description .= " Link Meeting: {$interview->meeting_link}";
        }

        $dtStart = $interview->interview_date->format('Ymd\THis');
        $dtEnd = $interview->interview_date->copy()->addHour()->format('Ymd\THis');

        $icsContent = "BEGIN:VCALENDAR\r\n" .
            "VERSION:2.0\r\n" .
            "PRODID:-//JobTrack//NONSGML iCalendar Export//ID\r\n" .
            "BEGIN:VEVENT\r\n" .
            "UID:" . uniqid() . "@jobtrack.com\r\n" .
            "DTSTAMP:" . date('Ymd\THis\Z') . "\r\n" .
            "DTSTART:" . $dtStart . "\r\n" .
            "DTEND:" . $dtEnd . "\r\n" .
            "SUMMARY:" . addcslashes($summary, ",\\;") . "\r\n" .
            "DESCRIPTION:" . addcslashes($description, ",\\;") . "\r\n" .
            "END:VEVENT\r\n" .
            "END:VCALENDAR\r\n";

        return response($icsContent)
            ->header('Content-Type', 'text/calendar; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="wawancara-' . $interview->id . '.ics"');
    }
}
