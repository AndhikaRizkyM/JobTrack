<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\ApplicationTimeline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SmartDetectionController extends Controller
{
    /**
     * Parse WhatsApp message snippet and recommend status update
     */
    public function parseWhatsApp(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'job_application_id' => 'required|exists:job_applications,id',
        ]);

        $message = strtolower($request->message);
        $app = JobApplication::where('user_id', Auth::id())->findOrFail($request->job_application_id);

        $detectedStatus = 'Applied';
        $confidence = 70;
        $title = 'Aktivitas WhatsApp Terdeteksi';

        if (str_contains($message, 'interview') || str_contains($message, 'wawancara')) {
            $detectedStatus = 'Interview';
            $confidence = 95;
            $title = 'Undangan Interview';
        } elseif (str_contains($message, 'offering') || str_contains($message, 'penawaran') || str_contains($message, 'surat penawaran')) {
            $detectedStatus = 'Offering';
            $confidence = 98;
            $title = 'Offering Letter';
        } elseif (str_contains($message, 'test') || str_contains($message, 'assessment') || str_contains($message, 'psikotes') || str_contains($message, 'coding')) {
            $detectedStatus = 'Assessment';
            $confidence = 90;
            $title = 'Undangan Assessment / Test';
        } elseif (str_contains($message, 'selamat') || str_contains($message, 'diterima') || str_contains($message, 'welcome to team')) {
            $detectedStatus = 'Accepted';
            $confidence = 92;
            $title = 'Diterima Bekerja';
        } elseif (str_contains($message, 'maaf') || str_contains($message, 'belum dapat melanjutkan') || str_contains($message, 'kualifikasi')) {
            $detectedStatus = 'Rejected';
            $confidence = 88;
            $title = 'Pemberitahuan Penolakan';
        }

        return response()->json([
            'success' => true,
            'application_id' => $app->id,
            'company_name' => $app->company->name,
            'position' => $app->position,
            'current_status' => $app->status,
            'recommended_status' => $detectedStatus,
            'confidence' => $confidence,
            'title' => $title,
            'snippet' => mb_substr($request->message, 0, 150) . '...',
        ]);
    }

    /**
     * Simulate Smart Email Scan
     */
    public function scanEmailSimulated()
    {
        $userId = Auth::id();
        $apps = JobApplication::where('user_id', $userId)
            ->whereIn('status', ['Applied', 'HR Reviewed'])
            ->with('company')
            ->get();

        if ($apps->isEmpty()) {
            return response()->json([
                'has_detection' => false,
                'message' => 'Tidak ada email recruitment baru yang memerlukan update status.'
            ]);
        }

        $sampleApp = $apps->random();
        
        return response()->json([
            'has_detection' => true,
            'detection' => [
                'application_id' => $sampleApp->id,
                'company_name' => $sampleApp->company->name,
                'position' => $sampleApp->position,
                'email_subject' => 'Interview Invitation - ' . $sampleApp->position . ' at ' . $sampleApp->company->name,
                'email_sender' => 'recruitment@' . strtolower(str_replace(' ', '', $sampleApp->company->name)) . '.com',
                'recommended_status' => 'Interview',
                'snippet' => 'Dear Candidate, We would like to invite you for a Technical Interview next week...',
            ]
        ]);
    }
}
