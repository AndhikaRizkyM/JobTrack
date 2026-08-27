<x-app-layout>
    <x-slot name="title">Persiapan Wawancara - JobTrack</x-slot>

    <div class="space-y-6">
        <!-- Seragam Header Banner -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20 shrink-0">
                    <i data-lucide="sparkles" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Persiapan Wawancara</h1>
                        <span class="px-2.5 py-0.5 bg-slate-100 text-slate-700 border border-slate-200/80 text-[11px] font-bold rounded-full">
                            {{ count($preps) }} Catatan STAR
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Rancang jawaban terstruktur berbasis teknik STAR (Situation, Task, Action, Result) & profil pewawancara.</p>
                </div>
            </div>

            <button onclick="openModal('createPrepModal')" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 flex items-center justify-center gap-2 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Catatan Baru</span>
            </button>
        </div>

        <!-- Quick STAR Method Info Grid (Kards Seragam) -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-3xl border border-slate-200/80 shadow-2xs flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-extrabold text-xs shrink-0 border border-blue-100">S</div>
                <div>
                    <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Situation</h4>
                    <p class="text-[11px] text-slate-500 font-medium leading-relaxed">Jelaskan latar belakang, konteks proyek, & tantangan utama.</p>
                </div>
            </div>
            <div class="bg-white p-4 rounded-3xl border border-slate-200/80 shadow-2xs flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-extrabold text-xs shrink-0 border border-amber-100">T</div>
                <div>
                    <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Task</h4>
                    <p class="text-[11px] text-slate-500 font-medium leading-relaxed">Sebutkan tanggung jawab & target khusus yang harus Anda capai.</p>
                </div>
            </div>
            <div class="bg-white p-4 rounded-3xl border border-slate-200/80 shadow-2xs flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-extrabold text-xs shrink-0 border border-emerald-100">A</div>
                <div>
                    <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Action</h4>
                    <p class="text-[11px] text-slate-500 font-medium leading-relaxed">Uraikan langkah spesifik, ide, & eksekusi teknologi secara langsung.</p>
                </div>
            </div>
            <div class="bg-white p-4 rounded-3xl border border-slate-200/80 shadow-2xs flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-extrabold text-xs shrink-0 border border-purple-100">R</div>
                <div>
                    <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Result</h4>
                    <p class="text-[11px] text-slate-500 font-medium leading-relaxed">Tampilkan hasil konkret dengan persentase & angka pencapaian.</p>
                </div>
            </div>
        </div>

        <!-- Preps List Container -->
        @if($preps->isEmpty())
            <!-- Empty State Card (Seragam) -->
            <div class="bg-white border border-slate-200/80 rounded-3xl p-12 text-center space-y-4 shadow-2xs">
                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center mx-auto border border-blue-100">
                    <i data-lucide="sparkles" class="w-8 h-8"></i>
                </div>
                <div class="space-y-1 max-w-md mx-auto">
                    <h3 class="text-base font-extrabold text-slate-900">Belum Ada Catatan Persiapan Wawancara</h3>
                    <p class="text-xs text-slate-500 font-medium">
                        Buat jawaban terstruktur metode STAR pertama Anda, catat profil pewawancara, dan siap 100% menghadapi interview.
                    </p>
                </div>
                <button onclick="openModal('createPrepModal')" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 inline-flex items-center gap-2 transition-all">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>Tambah Catatan Pertama</span>
                </button>
            </div>
        @else
            <!-- List of Interview Preps Cards -->
            <div class="space-y-4">
                @foreach($preps as $prep)
                    <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-2xs hover:shadow-md transition-all space-y-4">
                        <!-- Top Card Header -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <h3 class="font-extrabold text-sm text-slate-900 tracking-tight">{{ $prep->title }}</h3>
                                    @if($prep->jobApplication)
                                        <span class="px-2.5 py-0.5 bg-blue-50 text-blue-600 border border-blue-200 text-[10px] font-bold rounded-full">
                                            {{ $prep->jobApplication->company->name ?? 'Perusahaan' }} - {{ $prep->jobApplication->position }}
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-4 text-xs text-slate-500 font-medium">
                                    @if($prep->interviewer_name)
                                        <span class="flex items-center gap-1">
                                            <i data-lucide="user-check" class="w-3.5 h-3.5 text-blue-600"></i>
                                            <span>Pewawancara: <strong class="text-slate-700">{{ $prep->interviewer_name }}</strong> ({{ $prep->interviewer_role ?? 'HR/User' }})</span>
                                        </span>
                                    @endif
                                    <span class="flex items-center gap-1 text-[11px] text-slate-400">
                                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                        <span>Diperbarui {{ $prep->updated_at->diffForHumans() }}</span>
                                    </span>
                                </div>
                            </div>
                            <!-- Card Actions -->
                            <div class="flex items-center gap-1.5">
                                <button onclick="editPrep({{ json_encode($prep) }})" class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all" title="Edit Catatan">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </button>
                                <form action="{{ route('interview-prep.destroy', $prep->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan persiapan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all" title="Hapus Catatan">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- STAR Method 4 Blocks -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <!-- Situation -->
                            <div class="bg-slate-50/70 border border-slate-200/60 p-4 rounded-2xl space-y-1">
                                <div class="flex items-center gap-2 text-[11px] font-extrabold text-blue-600 uppercase tracking-wider">
                                    <span class="w-4 h-4 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-[9px]">S</span>
                                    <span>Situation (Situasi)</span>
                                </div>
                                <p class="text-xs text-slate-700 leading-relaxed font-medium whitespace-pre-line">
                                    {{ $prep->star_situation ?: 'Belum diisi. Jelaskan latar belakang atau tantangan utama.' }}
                                </p>
                            </div>

                            <!-- Task -->
                            <div class="bg-slate-50/70 border border-slate-200/60 p-4 rounded-2xl space-y-1">
                                <div class="flex items-center gap-2 text-[11px] font-extrabold text-amber-600 uppercase tracking-wider">
                                    <span class="w-4 h-4 rounded bg-amber-100 text-amber-700 flex items-center justify-center text-[9px]">T</span>
                                    <span>Task (Tugas & Target)</span>
                                </div>
                                <p class="text-xs text-slate-700 leading-relaxed font-medium whitespace-pre-line">
                                    {{ $prep->star_task ?: 'Belum diisi. Jelaskan tanggung jawab dan target khusus yang ditugaskan.' }}
                                </p>
                            </div>

                            <!-- Action -->
                            <div class="bg-slate-50/70 border border-slate-200/60 p-4 rounded-2xl space-y-1">
                                <div class="flex items-center gap-2 text-[11px] font-extrabold text-emerald-600 uppercase tracking-wider">
                                    <span class="w-4 h-4 rounded bg-emerald-100 text-emerald-700 flex items-center justify-center text-[9px]">A</span>
                                    <span>Action (Tindakan Nyata)</span>
                                </div>
                                <p class="text-xs text-slate-700 leading-relaxed font-medium whitespace-pre-line">
                                    {{ $prep->star_action ?: 'Belum diisi. Uraikan langkah eksekusi & teknologi yang Anda pilih.' }}
                                </p>
                            </div>

                            <!-- Result -->
                            <div class="bg-slate-50/70 border border-slate-200/60 p-4 rounded-2xl space-y-1">
                                <div class="flex items-center gap-2 text-[11px] font-extrabold text-purple-600 uppercase tracking-wider">
                                    <span class="w-4 h-4 rounded bg-purple-100 text-purple-700 flex items-center justify-center text-[9px]">R</span>
                                    <span>Result (Hasil & Dampak)</span>
                                </div>
                                <p class="text-xs text-slate-700 leading-relaxed font-medium whitespace-pre-line">
                                    {{ $prep->star_result ?: 'Belum diisi. Sebutkan hasil angka kuantitatif atau efisiensi yang dicapai.' }}
                                </p>
                            </div>
                        </div>

                        <!-- Technical Notes & Questions to Ask -->
                        @if($prep->technical_notes || $prep->questions_to_ask)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-1">
                                @if($prep->technical_notes)
                                    <div class="bg-blue-50/50 border border-blue-100 p-3.5 rounded-2xl space-y-1">
                                        <h4 class="text-xs font-extrabold text-blue-900 flex items-center gap-1.5">
                                            <i data-lucide="code" class="w-3.5 h-3.5 text-blue-600"></i>
                                            <span>Catatan Teknis</span>
                                        </h4>
                                        <p class="text-xs text-slate-700 leading-relaxed whitespace-pre-line font-medium">
                                            {{ $prep->technical_notes }}
                                        </p>
                                    </div>
                                @endif

                                @if($prep->questions_to_ask)
                                    <div class="bg-amber-50/50 border border-amber-100 p-3.5 rounded-2xl space-y-1">
                                        <h4 class="text-xs font-extrabold text-amber-900 flex items-center gap-1.5">
                                            <i data-lucide="help-circle" class="w-3.5 h-3.5 text-amber-600"></i>
                                            <span>Pertanyaan untuk Pewawancara</span>
                                        </h4>
                                        <p class="text-xs text-slate-700 leading-relaxed whitespace-pre-line font-medium">
                                            {{ $prep->questions_to_ask }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <!-- Checklist H-1 Wawancara -->
                        @if($prep->checklist_items && count($prep->checklist_items) > 0)
                            <div class="pt-2 border-t border-slate-100">
                                <h4 class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2 flex items-center gap-1.5">
                                    <i data-lucide="check-square" class="w-3.5 h-3.5 text-emerald-600"></i>
                                    <span>Checklist H-1 Wawancara</span>
                                </h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2">
                                    @foreach($prep->checklist_items as $index => $item)
                                        <div class="flex items-center gap-2 p-2 bg-slate-50 rounded-xl border border-slate-200/60 text-xs font-medium text-slate-700">
                                            <input type="checkbox" checked disabled class="rounded text-blue-600 focus:ring-blue-500 w-4 h-4">
                                            <span class="text-[11px]">{{ is_array($item) ? ($item['label'] ?? '') : $item }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach

                <!-- Pagination -->
                <div class="pt-4">
                    {{ $preps->links() }}
                </div>
            </div>
        @endif
    </div>

    <!-- CREATE PREPARATION MODAL -->
    <div id="createPrepModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4 md:p-6">
        <div class="bg-white w-full max-w-3xl rounded-[32px] shadow-2xl border border-slate-200/80 p-6 md:p-8 space-y-6 max-h-[90vh] overflow-y-auto">
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="sparkles" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base tracking-tight">Tambah Catatan Persiapan Wawancara</h3>
                        <p class="text-xs text-slate-500">Susun metode STAR & informasi pewawancara secara terstruktur.</p>
                    </div>
                </div>
                <button onclick="closeModal('createPrepModal')" class="p-2 text-slate-400 hover:text-slate-600 rounded-xl hover:bg-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('interview-prep.store') }}" method="POST" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Title -->
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-xs font-bold text-slate-700">Judul Catatan / Skenario Persiapan <span class="text-rose-500">*</span></label>
                        <input type="text" name="title" required placeholder="Contoh: Jawaban STAR Kasus Scaling Database & Refactoring API" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                    </div>

                    <!-- Job Application Link -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Hubungkan ke Lamaran Pekerjaan (Opsional)</label>
                        <select name="job_application_id" class="w-full custom-select px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                            <option value="" disabled selected>-- Pilih Lamaran Pekerjaan --</option>
                            @foreach($applications as $app)
                                <option value="{{ $app->id }}">{{ $app->company->name ?? 'Perusahaan' }} - {{ $app->position }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Interviewer Info -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Nama & Peran Pewawancara (Opsional)</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" name="interviewer_name" placeholder="Nama HR / User" class="w-full px-3 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                            <input type="text" name="interviewer_role" placeholder="Peran (misal: VP Eng)" class="w-full px-3 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                        </div>
                    </div>
                </div>

                <!-- STAR Method Inputs Grid -->
                <div class="space-y-3 pt-2">
                    <h4 class="text-xs font-extrabold text-blue-600 uppercase tracking-wider">Metode STAR (Situation, Task, Action, Result)</h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- S: Situation -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-blue-700 flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-[10px] font-extrabold">S</span>
                                <span>Situation (Situasi Latar Belakang)</span>
                            </label>
                            <textarea name="star_situation" rows="3" placeholder="Ceritakan latar belakang situasi, konteks proyek, atau tantangan utama..." class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600"></textarea>
                        </div>

                        <!-- T: Task -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-amber-700 flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded bg-amber-100 text-amber-700 flex items-center justify-center text-[10px] font-extrabold">T</span>
                                <span>Task (Tugas & Tanggung Jawab)</span>
                            </label>
                            <textarea name="star_task" rows="3" placeholder="Tugas spesifik apa yang diberikan kepada Anda dan apa target utamanya?" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-amber-600"></textarea>
                        </div>

                        <!-- A: Action -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-emerald-700 flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded bg-emerald-100 text-emerald-700 flex items-center justify-center text-[10px] font-extrabold">A</span>
                                <span>Action (Tindakan Nyata)</span>
                            </label>
                            <textarea name="star_action" rows="3" placeholder="Jelaskan langkah nyata, algoritma, atau strategi teknis yang Anda pilih secara mendetail..." class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-emerald-600"></textarea>
                        </div>

                        <!-- R: Result -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-purple-700 flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded bg-purple-100 text-purple-700 flex items-center justify-center text-[10px] font-extrabold">R</span>
                                <span>Result (Hasil & Dampak)</span>
                            </label>
                            <textarea name="star_result" rows="3" placeholder="Hasil konkret apa yang dicapai? Sertakan persentase efisiensi atau statistik..." class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-purple-600"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Technical Notes & Questions to Ask -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Catatan Teknis & Kata Kunci Penting</label>
                        <textarea name="technical_notes" rows="2" placeholder="Sebutkan keyword seperti Microservices, Redis Caching, CI/CD..." class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600"></textarea>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Daftar Pertanyaan untuk Pewawancara</label>
                        <textarea name="questions_to_ask" rows="2" placeholder="Contoh: Bagaimana ekspansi tim ini 6 bulan ke depan?" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600"></textarea>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" onclick="closeModal('createPrepModal')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-all">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                        Simpan Catatan Persiapan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT PREPARATION MODAL -->
    <div id="editPrepModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4 md:p-6">
        <div class="bg-white w-full max-w-3xl rounded-[32px] shadow-2xl border border-slate-200/80 p-6 md:p-8 space-y-6 max-h-[90vh] overflow-y-auto">
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="edit-3" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base tracking-tight">Edit Catatan Persiapan Wawancara</h3>
                        <p class="text-xs text-slate-500">Perbarui detail metode STAR & catatan pendukung.</p>
                    </div>
                </div>
                <button onclick="closeModal('editPrepModal')" class="p-2 text-slate-400 hover:text-slate-600 rounded-xl hover:bg-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form id="editPrepForm" method="POST" class="space-y-5">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-xs font-bold text-slate-700">Judul Catatan / Skenario Persiapan <span class="text-rose-500">*</span></label>
                        <input type="text" id="edit_title" name="title" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Hubungkan ke Lamaran Pekerjaan</label>
                        <select id="edit_job_application_id" name="job_application_id" class="w-full custom-select px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                            <option value="">-- Tanpa Lamaran Spesifik --</option>
                            @foreach($applications as $app)
                                <option value="{{ $app->id }}">{{ $app->company->name ?? 'Perusahaan' }} - {{ $app->position }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Nama & Peran Pewawancara</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" id="edit_interviewer_name" name="interviewer_name" placeholder="Nama" class="w-full px-3 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                            <input type="text" id="edit_interviewer_role" name="interviewer_role" placeholder="Peran" class="w-full px-3 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                        </div>
                    </div>
                </div>

                <div class="space-y-3 pt-2">
                    <h4 class="text-xs font-extrabold text-blue-600 uppercase tracking-wider">Metode STAR</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-blue-700">Situation</label>
                            <textarea id="edit_star_situation" name="star_situation" rows="3" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600"></textarea>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-amber-700">Task</label>
                            <textarea id="edit_star_task" name="star_task" rows="3" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-amber-600"></textarea>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-emerald-700">Action</label>
                            <textarea id="edit_star_action" name="star_action" rows="3" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-emerald-600"></textarea>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-purple-700">Result</label>
                            <textarea id="edit_star_result" name="star_result" rows="3" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-purple-600"></textarea>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Catatan Teknis</label>
                        <textarea id="edit_technical_notes" name="technical_notes" rows="2" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600"></textarea>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Daftar Pertanyaan untuk Pewawancara</label>
                        <textarea id="edit_questions_to_ask" name="questions_to_ask" rows="2" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600"></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" onclick="closeModal('editPrepModal')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-all">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editPrep(prep) {
            document.getElementById('editPrepForm').action = '/interview-prep/' + prep.id;
            document.getElementById('edit_title').value = prep.title || '';
            document.getElementById('edit_job_application_id').value = prep.job_application_id || '';
            document.getElementById('edit_interviewer_name').value = prep.interviewer_name || '';
            document.getElementById('edit_interviewer_role').value = prep.interviewer_role || '';
            document.getElementById('edit_star_situation').value = prep.star_situation || '';
            document.getElementById('edit_star_task').value = prep.star_task || '';
            document.getElementById('edit_star_action').value = prep.star_action || '';
            document.getElementById('edit_star_result').value = prep.star_result || '';
            document.getElementById('edit_technical_notes').value = prep.technical_notes || '';
            document.getElementById('edit_questions_to_ask').value = prep.questions_to_ask || '';
            openModal('editPrepModal');
        }
    </script>
</x-app-layout>
