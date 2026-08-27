<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageTemplateController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        $applications = JobApplication::where('user_id', $userId)
            ->with('company')
            ->orderBy('applied_date', 'desc')
            ->get();

        $selectedApp = null;
        if ($request->has('application_id') && $request->application_id != '') {
            $selectedApp = $applications->firstWhere('id', $request->application_id);
        }

        // Preset templates
        $templates = [
            [
                'id' => 'followup_1week',
                'title' => 'Follow-Up Status Lamaran (1 Minggu)',
                'category' => 'Follow-up HR',
                'language' => 'Bahasa Indonesia',
                'description' => 'Gunakan pesan ini jika belum ada kabar setelah 1–2 minggu pengiriman berkas.',
                'content' => "Yth. Tim Rekrutmen {NAMA_PERUSAHAAN},\n\nSemoga Bapak/Ibu dalam keadaan sehat.\n\nSaya {NAMA_PELAMAR}, yang pada tanggal {TANGGAL_MELAMAR} mengajukan lamaran untuk posisi {POSISI}. Saya ingin menanyakan perkembangan proses seleksi untuk posisi tersebut.\n\nSaya sangat tertarik untuk berkontribusi di {NAMA_PERUSAHAAN} dan siap memberikan informasi tambahan jika diperlukan.\n\nTerima kasih atas waktu dan perhatian Bapak/Ibu.\n\nHormat saya,\n{NAMA_PELAMAR}\n{EMAIL_PELAMAR}",
            ],
            [
                'id' => 'interview_confirmation',
                'title' => 'Konfirmasi Kehadiran Wawancara',
                'category' => 'Wawancara',
                'language' => 'Bahasa Indonesia',
                'description' => 'Gunakan untuk mengonfirmasi kehadiran undangan wawancara (Online/Offline).',
                'content' => "Yth. Tim HR {NAMA_PERUSAHAAN},\n\nTerima kasih atas undangan wawancara untuk posisi {POSISI}.\n\nMelalui pesan ini, saya mengonfirmasi bahwa saya SIAP hadir pada sesi wawancara yang telah dijadwalkan. Saya telah menyiapkan berkas dan portofolio pendukung.\n\nApabila ada dokumen atau persiapan tambahan yang perlu saya lengkapi sebelum sesi dimulai, mohon untuk dapat menginformasikannya.\n\nTerima kasih dan sampai jumpa di sesi wawancara.\n\nHormat saya,\n{NAMA_PELAMAR}",
            ],
            [
                'id' => 'thank_you_post_interview',
                'title' => 'Ucapan Terima Kasih Pasca Wawancara',
                'category' => 'Wawancara',
                'language' => 'Bahasa Indonesia',
                'description' => 'Kirim pesan ini 2–4 jam setelah sesi interview selesai untuk memberikan kesan positif.',
                'content' => "Yth. Tim Rekrutmen & Pewawancara {NAMA_PERUSAHAAN},\n\nTerima kasih banyak atas kesempatan wawancara posisi {POSISI} pada hari ini. Saya sangat menikmati diskusi kita mengenai kultur kerja dan target tim {NAMA_PERUSAHAAN}.\n\nDiskusi tadi semakin meyakinkan saya bahwa latar belakang saya di bidang ini dapat memberikan kontribusi nyata bagi perusahaan.\n\nSaya menantikan kabar baik selanjutnya.\n\nSalam hangat,\n{NAMA_PELAMAR}",
            ],
            [
                'id' => 'salary_negotiation',
                'title' => 'Negosiasi Penawaran Gaji (Salary Negotiation)',
                'category' => 'Penawaran Kerja',
                'language' => 'Bahasa Indonesia',
                'description' => 'Kirim pesan ini untuk mengajukan penyesuaian nominal penawaran gaji secara sopan.',
                'content' => "Yth. Tim HR {NAMA_PERUSAHAAN},\n\nTerima kasih banyak atas surat penawaran kerja (Job Offer) untuk posisi {POSISI} yang telah dikirimkan.\n\nSaya sangat antusias dengan kesempatan untuk bergabung. Berdasarkan analisis pengalaman kerja dan tolok ukur industri untuk peran ini, saya ingin mendiskusikan kemungkinan penyesuaian gaji pokok di kisaran {EKSPEKTASI_GAJI}.\n\nSaya sangat bersedia untuk berdiskusi lebih lanjut mengenai angka ini dan benefit pendukung lainnya.\n\nTerima kasih atas pengertian Bapak/Ibu.\n\nHormat saya,\n{NAMA_PELAMAR}",
            ],
            [
                'id' => 'followup_en',
                'title' => 'Professional Application Follow-up (English)',
                'category' => 'Follow-up HR',
                'language' => 'English',
                'description' => 'Professional follow-up template in English for multinational companies.',
                'content' => "Dear Hiring Team at {NAMA_PERUSAHAAN},\n\nI hope this message finds you well.\n\nI am writing to politely follow up on my application for the {POSISI} position submitted on {TANGGAL_MELAMAR}. I remain very enthusiastic about the opportunity to join {NAMA_PERUSAHAAN} and contribute to your team.\n\nPlease let me know if you require any additional information or portfolio samples from my end.\n\nThank you for your time and consideration.\n\nBest regards,\n{NAMA_PELAMAR}\n{EMAIL_PELAMAR}",
            ]
        ];

        return view('message_templates.index', compact('applications', 'selectedApp', 'templates'));
    }
}
