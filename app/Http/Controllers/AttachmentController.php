<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $attachments = Attachment::whereHas('jobApplication', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->with('jobApplication.company')
        ->orderBy('created_at', 'desc')
        ->paginate(15);

        $applications = JobApplication::where('user_id', $userId)->with('company')->get();

        return view('files.index', compact('attachments', 'applications'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'job_application_id' => 'required|exists:job_applications,id',
            'title' => 'required|string|max:255',
            'type' => 'required|string',
            'file' => 'required|file|mimes:pdf,doc,docx,png,jpg,jpeg|max:10240', // 10MB
        ]);

        $app = JobApplication::where('user_id', Auth::id())->findOrFail($request->job_application_id);

        $file = $request->file('file');
        $filePath = $file->store('attachments', 'public');

        Attachment::create([
            'job_application_id' => $app->id,
            'title' => $request->title,
            'type' => $request->type,
            'file_path' => $filePath,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getClientMimeType(),
        ]);

        return redirect()->back()->with('success', 'File lampiran berhasil diunggah!');
    }

    public function destroy(Attachment $attachment)
    {
        if ($attachment->jobApplication->user_id !== Auth::id()) {
            abort(403);
        }

        if (Storage::disk('public')->exists($attachment->file_path)) {
            Storage::disk('public')->delete($attachment->file_path);
        }

        $attachment->delete();

        return redirect()->back()->with('success', 'File lampiran berhasil dihapus!');
    }
}
