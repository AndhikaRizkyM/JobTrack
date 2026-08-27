<x-app-layout>
    <x-slot name="title">Dokumen CV & Portofolio - JobTrack</x-slot>

    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20 shrink-0">
                    <i data-lucide="folder-open" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Repositori Dokumen CV & Portofolio</h1>
                        <span class="px-2.5 py-0.5 bg-slate-100 text-slate-700 border border-slate-200/80 text-[11px] font-bold rounded-full">
                            {{ count($attachments) }} Berkas
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola versi CV, surat lamaran, portofolio, dan dokumen pendukung melamar kerja.</p>
                </div>
            </div>

            <button onclick="openModal('addAttachmentModal')" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 flex items-center justify-center gap-2 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <i data-lucide="upload-cloud" class="w-4 h-4"></i>
                <span>Unggah Dokumen</span>
            </button>
        </div>

        <!-- Documents Table -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="p-4">Nama Dokumen</th>
                            <th class="p-4">Tipe Dokumen</th>
                            <th class="p-4">Lamaran Terkait</th>
                            <th class="p-4">Ukuran</th>
                            <th class="p-4">Tanggal Unggah</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($attachments as $att)
                            <tr class="hover:bg-slate-50/80 transition-all">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 rounded-xl bg-blue-50 text-blue-600">
                                            <i data-lucide="file-text" class="w-4 h-4"></i>
                                        </div>
                                        <div class="font-extrabold text-slate-900 text-xs">{{ $att->file_name }}</div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                        {{ $att->file_type }}
                                    </span>
                                </td>
                                <td class="p-4 font-semibold text-slate-600">
                                    {{ $att->jobApplication ? ($att->jobApplication->company->name ?? '') . ' - ' . $att->jobApplication->position : 'Umum' }}
                                </td>
                                <td class="p-4 text-slate-500">{{ round(($att->file_size ?? 102400) / 1024) }} KB</td>
                                <td class="p-4 text-slate-400">{{ $att->created_at ? $att->created_at->format('d M Y') : '-' }}</td>
                                <td class="p-4 text-right space-x-2">
                                    <a href="{{ Storage::url($att->file_path) }}" target="_blank" class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold rounded-xl text-xs inline-flex items-center gap-1 transition-all">
                                        <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                        <span>Unduh</span>
                                    </a>
                                    <form action="{{ route('attachments.destroy', $att->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus dokumen ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl text-xs font-bold transition-all">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-xs text-slate-400">Belum ada dokumen CV atau portofolio diunggah.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- UPLOAD ATTACHMENT MODAL -->
    <div id="addAttachmentModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4 md:p-6">
        <div class="bg-white w-full max-w-md rounded-[32px] shadow-2xl border border-slate-200/80 p-6 md:p-8 space-y-6">
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="upload-cloud" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base tracking-tight">Unggah Dokumen Baru</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Unggah berkas CV, surat lamaran, atau portofolio Anda.</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('addAttachmentModal')" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-all shrink-0"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>

            <!-- Modal Form -->
            <form action="{{ route('attachments.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="file-text" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Nama Dokumen *</span>
                    </label>
                    <input type="text" name="file_name" required placeholder="Misal: CV Latest 2026 - ATS Friendly" class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="tag" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Tipe Dokumen *</span>
                    </label>
                    <select name="file_type" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                        <option value="Curriculum Vitae (CV)">Curriculum Vitae (CV)</option>
                        <option value="Surat Lamaran (Cover Letter)">Surat Lamaran (Cover Letter)</option>
                        <option value="Portofolio Karya">Portofolio Karya</option>
                        <option value="Sertifikat / Transkrip">Sertifikat / Transkrip</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="paperclip" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>File Dokumen (PDF/DOCX/PNG) *</span>
                    </label>
                    <input type="file" name="file" required class="w-full px-3 py-2 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all outline-none">
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeModal('addAttachmentModal')" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-all">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">Unggah Berkas</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
