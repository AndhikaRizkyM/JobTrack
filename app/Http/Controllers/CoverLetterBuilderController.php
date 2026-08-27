<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\Attachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CoverLetterBuilderController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        $applications = JobApplication::where('user_id', $userId)
            ->with('company')
            ->orderBy('applied_date', 'desc')
            ->get();

        return view('cover_letters.builder', compact('applications'));
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'applicant_name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'years_experience' => 'required|string',
            'key_skills' => 'required|string',
            'tone' => 'required|string|in:formal,modern,english',
            'motivation' => 'nullable|string',
        ]);

        $name = $validated['applicant_name'];
        $company = $validated['company_name'];
        $position = $validated['position'];
        $exp = $validated['years_experience'];
        $skills = $validated['key_skills'];
        $motivation = $validated['motivation'] ?? 'perusahaan ini memiliki reputasi yang sangat baik di industri dan komitmen kuat pada inovasi';

        if ($validated['tone'] === 'english') {
            $letter = "Dear Hiring Manager,\n\nI am writing to express my strong interest in the {$position} position at {$company}. With {$exp} of experience in the industry, I have developed solid expertise in {$skills}.\n\nThroughout my career, I have consistently delivered high-quality results by applying problem-solving abilities and effective collaboration. I am particularly drawn to {$company} because of its commitment to excellence and innovation.\n\nI am confident that my technical skills and proactive mindset make me a valuable candidate for this role. I would welcome the opportunity to discuss how my background fits your team's needs.\n\nThank you for your time and consideration.\n\nSincerely,\n{$name}";
        } elseif ($validated['tone'] === 'modern') {
            $letter = "Yth. Tim Rekrutmen {$company},\n\nSaya menulis surat ini untuk menyampaikan ketertarikan saya melamar posisi {$position} di {$company}. Berbekal {$exp} pengalaman kerja di bidang ini, saya memiliki keahlian utama dalam {$skills}.\n\nSaya mengagumi rekam jejak {$company} dan percaya bahwa {$motivation}. Dalam peran sebelumnya, saya terbiasa memimpin inisiatif, mengoptimalkan proses, dan bekerja cepat secara kolaboratif.\n\nBesar harapan saya untuk dapat berdiskusi langsung dalam sesi wawancara guna menjelaskan portofolio dan pencapaian saya secara lebih rinci.\n\nTerima kasih atas waktu dan perhatian Bapak/Ibu.\n\nHormat saya,\n{$name}";
        } else {
            // Formal
            $letter = "Yth. Manajer HRD / Tim Rekrutmen\n{$company}\n\nDengan hormat,\n\nSehubungan dengan informasi lowongan pekerjaan untuk posisi {$position} di {$company}, melalui surat ini saya bermaksud untuk mengajukan diri guna bergabung dengan perusahaan yang Bapak/Ibu pimpin.\n\nSaya memiliki latar belakang profesional selama {$exp} dengan spesialisasi keahlian meliputi {$skills}. Selama menjalankan tugas profesional, saya senantiasa menjunjung tinggi integritas, efisiensi kerja, serta orientasi pada target tim.\n\nSaya meyakini bahwa kualifikasi dan pengalaman saya sejalan dengan kebutuhan posisi {$position} di {$company}. Bersama surat ini, saya lampirkan curriculum vitae (CV) dan dokumen pendukung lainnya sebagai bahan pertimbangan.\n\nDemikian surat lamaran ini saya sampaikan. Atas perhatian dan kesempatan yang Bapak/Ibu berikan, saya ucapkan terima kasih.\n\nHormat saya,\n{$name}";
        }

        return response()->json([
            'success' => true,
            'letter' => $letter,
        ]);
    }

    public function saveToAttachment(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'job_application_id' => 'nullable|exists:job_applications,id',
        ]);

        $fileName = 'Cover_Letter_' . time() . '.txt';
        $filePath = 'attachments/' . Auth::id() . '/' . $fileName;

        Storage::disk('public')->put($filePath, $validated['content']);

        $attachment = Attachment::create([
            'user_id' => Auth::id(),
            'job_application_id' => $validated['job_application_id'] ?? null,
            'file_name' => $validated['title'] . '.txt',
            'file_path' => $filePath,
            'file_type' => 'txt',
            'file_size' => strlen($validated['content']),
            'category' => 'Cover Letter',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Surat lamaran berhasil disimpan ke Repositori Dokumen!',
            'attachment' => $attachment,
        ]);
    }
}
