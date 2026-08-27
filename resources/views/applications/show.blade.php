<x-app-layout>
    <x-slot name="title">Detail Lamaran {{ $application->position }} - {{ $application->company->name ?? '' }}</x-slot>

    <div class="space-y-6">
        <!-- Header Card -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20 shrink-0">
                    <i data-lucide="briefcase" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">{{ $application->position }}</h1>
                        <span class="px-2.5 py-0.5 bg-blue-50 text-blue-700 border border-blue-200/80 text-[11px] font-bold rounded-full">
                            {{ $application->status }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $application->company->name ?? 'Perusahaan' }} • Melamar via {{ $application->source }} ({{ $application->applied_date ? $application->applied_date->format('d M Y') : '-' }})</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button onclick="openModal('editApplicationModal')" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 flex items-center gap-1.5 transition-all hover:scale-[1.02] active:scale-[0.98]">
                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                    <span>Edit Data & Jadwal</span>
                </button>
                <a href="{{ route('applications.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold rounded-xl text-xs transition-all flex items-center gap-1.5">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Info Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Overview Card -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="font-extrabold text-slate-900 text-sm flex items-center gap-2">
                            <i data-lucide="file-text" class="w-4 h-4 text-blue-600"></i>
                            <span>Informasi Pekerjaan</span>
                        </h2>
                        <button onclick="openModal('editApplicationModal')" class="text-xs font-extrabold text-blue-600 hover:underline flex items-center gap-1">
                            <i data-lucide="edit-2" class="w-3.5 h-3.5"></i>
                            <span>Edit Informasi</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                        <div class="p-3.5 bg-slate-50/80 rounded-2xl border border-slate-100">
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Perusahaan</span>
                            <span class="font-extrabold text-slate-900">{{ $application->company->name ?? '-' }}</span>
                        </div>
                        <div class="p-3.5 bg-slate-50/80 rounded-2xl border border-slate-100">
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Tipe Pekerjaan</span>
                            <span class="font-extrabold text-slate-900">{{ $application->job_type }}</span>
                        </div>
                        <div class="p-3.5 bg-slate-50/80 rounded-2xl border border-slate-100">
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Mode Kerja</span>
                            <span class="font-extrabold text-slate-900">{{ $application->work_type }}</span>
                        </div>
                        <div class="p-3.5 bg-slate-50/80 rounded-2xl border border-slate-100">
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Prioritas</span>
                            <span class="font-extrabold text-slate-900">{{ $application->priority }}</span>
                        </div>
                        <div class="p-3.5 bg-slate-50/80 rounded-2xl border border-slate-100">
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Kisaran Gaji</span>
                            <span class="font-extrabold text-slate-900">{{ $application->salary_range ?? 'Tidak dicantumkan' }}</span>
                        </div>
                        <div class="p-3.5 bg-slate-50/80 rounded-2xl border border-slate-100">
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Batas Akhir</span>
                            <span class="font-extrabold text-slate-900">{{ $application->deadline ? $application->deadline->format('d M Y') : '-' }}</span>
                        </div>
                    </div>

                    @if($application->notes)
                        <div class="pt-2">
                            <span class="text-xs font-bold text-slate-700 block mb-1">Catatan Tambahan:</span>
                            <p class="text-xs text-slate-600 bg-slate-50/80 p-3.5 rounded-2xl border border-slate-100">{{ $application->notes }}</p>
                        </div>
                    @endif
                </div>

                <!-- Timelines List Card -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
                    <h2 class="font-extrabold text-slate-900 text-sm flex items-center gap-2">
                        <i data-lucide="activity" class="w-4 h-4 text-purple-600"></i>
                        <span>Kronologi Aktivitas & Perkembangan</span>
                    </h2>
                    <div class="relative pl-6 space-y-6 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                        @forelse($application->timelines as $tl)
                            <div class="relative">
                                <div class="absolute -left-[23px] top-0.5 w-3 h-3 rounded-full bg-blue-600 ring-4 ring-blue-50"></div>
                                <div class="space-y-1">
                                    <div class="flex items-center justify-between">
                                        <h4 class="font-extrabold text-xs text-slate-900">{{ $tl->title }}</h4>
                                        <span class="text-[10px] text-slate-400 font-medium">{{ $tl->date ? $tl->date->format('d M Y H:i') : '' }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600">{{ $tl->description }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 text-center py-4">Belum ada catatan kronologi.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right Interviews & Calendar Integration Column -->
            <div class="space-y-6">
                <!-- Interviews Card -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="font-extrabold text-slate-900 text-sm flex items-center gap-2">
                            <i data-lucide="calendar" class="w-4 h-4 text-indigo-600"></i>
                            <span>Jadwal Wawancara</span>
                        </h2>
                        <button onclick="openModal('editApplicationModal')" class="text-xs font-extrabold text-indigo-600 hover:underline flex items-center gap-1">
                            <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                            <span>Atur Jadwal</span>
                        </button>
                    </div>

                    <div class="space-y-3">
                        @forelse($application->interviews as $invItem)
                            <div class="p-4 bg-indigo-50/60 border border-indigo-100 rounded-2xl space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <span class="font-extrabold text-xs text-slate-900">{{ $invItem->title }}</span>
                                    <span class="px-2.5 py-0.5 bg-indigo-100 text-indigo-700 text-[10px] font-bold rounded-full">{{ $invItem->interview_type }}</span>
                                </div>
                                <p class="text-[11px] text-slate-600 font-medium flex items-center gap-1.5">
                                    <i data-lucide="clock" class="w-3.5 h-3.5 text-indigo-500"></i>
                                    <span>{{ $invItem->interview_date->format('d M Y - H:i') }} WIB</span>
                                </p>

                                @if($invItem->meeting_link)
                                    <a href="{{ $invItem->meeting_link }}" target="_blank" class="text-xs font-extrabold text-blue-600 hover:underline flex items-center gap-1">
                                        <i data-lucide="video" class="w-3.5 h-3.5 text-blue-600"></i>
                                        <span>Buka Link Meeting Virtual</span>
                                    </a>
                                @endif

                                <!-- Calendar Action Buttons -->
                                <div class="pt-2 flex flex-wrap items-center gap-2 border-t border-indigo-100/80">
                                    <a href="{{ $invItem->google_calendar_url }}" target="_blank" class="px-2.5 py-1 bg-white border border-indigo-200 text-indigo-700 font-extrabold rounded-xl text-[10px] flex items-center gap-1 shadow-2xs hover:bg-indigo-50 transition-all">
                                        <i data-lucide="calendar-plus" class="w-3 h-3 text-indigo-600"></i>
                                        <span>Google Calendar</span>
                                    </a>
                                    <a href="{{ $invItem->ics_url }}" class="px-2.5 py-1 bg-white border border-slate-200 text-slate-700 font-bold rounded-xl text-[10px] flex items-center gap-1 hover:bg-slate-100 transition-all">
                                        <i data-lucide="download" class="w-3 h-3 text-slate-500"></i>
                                        <span>File .ics</span>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="p-6 bg-slate-50 rounded-2xl border border-slate-200/60 text-center space-y-2">
                                <p class="text-xs text-slate-400">Belum ada jadwal wawancara.</p>
                                <button onclick="openModal('editApplicationModal')" class="px-3 py-1.5 bg-blue-600 text-white rounded-xl text-xs font-extrabold shadow-2xs">
                                    Tambah Jadwal & Link
                                </button>
                            </div>
                        @endforelse
                </div>

                <!-- Persiapan Wawancara (STAR Method Hub) -->
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 space-y-4 shadow-xs">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <i data-lucide="target" class="w-4 h-4 text-indigo-600"></i>
                            <h3 class="font-extrabold text-slate-900 text-sm tracking-tight">Hub Persiapan Wawancara (Metode STAR)</h3>
                        </div>
                        <span class="px-2.5 py-0.5 bg-indigo-50 text-indigo-700 text-[10px] font-extrabold rounded-full border border-indigo-200/60">Flashcard Guide</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div class="p-3.5 bg-blue-50/50 border border-blue-100 rounded-2xl space-y-1">
                            <span class="text-[10px] font-black uppercase tracking-wider text-blue-600">S - Situation (Situasi Tantangan)</span>
                            <p class="text-xs text-slate-700 font-medium">Jelaskan konteks latar belakang proyek atau masalah utama yang Anda hadapi.</p>
                        </div>
                        <div class="p-3.5 bg-indigo-50/50 border border-indigo-100 rounded-2xl space-y-1">
                            <span class="text-[10px] font-black uppercase tracking-wider text-indigo-600">T - Task (Tugas & Target)</span>
                            <p class="text-xs text-slate-700 font-medium">Uraikan peran spesifik dan tanggung jawab Anda dalam menyelesaikan tugas.</p>
                        </div>
                        <div class="p-3.5 bg-amber-50/50 border border-amber-100 rounded-2xl space-y-1">
                            <span class="text-[10px] font-black uppercase tracking-wider text-amber-700">A - Action (Aksi Nyata Anda)</span>
                            <p class="text-xs text-slate-700 font-medium">Rincikan langkah konkret, teknologi, atau strategi yang Anda eksekusi.</p>
                        </div>
                        <div class="p-3.5 bg-emerald-50/50 border border-emerald-100 rounded-2xl space-y-1">
                            <span class="text-[10px] font-black uppercase tracking-wider text-emerald-700">R - Result (Hasil Dampak)</span>
                            <p class="text-xs text-slate-700 font-medium">Sampaikan hasil terukur (metrik efisiensi +30%, penghematan waktu, dsb.).</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- EDIT APPLICATION & INTERVIEW MODAL -->
    <div id="editApplicationModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4 md:p-6">
        <div class="bg-white w-full max-w-2xl rounded-[32px] shadow-2xl border border-slate-200/80 p-6 md:p-8 space-y-6 max-h-[90vh] overflow-y-auto">
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="edit-3" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base tracking-tight">Edit Data & Jadwal Wawancara</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Perbarui informasi lamaran pekerjaan, jadwal, dan link meeting.</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('editApplicationModal')" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-all shrink-0"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>

            <!-- Modal Form -->
            <form action="{{ route('applications.update', $application->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Section 1: Main Application Fields -->
                <div class="space-y-4">
                    <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider flex items-center gap-1.5 pb-1 border-b border-slate-100">
                        <i data-lucide="file-text" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Informasi Utama Lamaran</span>
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="building-2" class="w-3.5 h-3.5 text-blue-600"></i>
                                <span>Perusahaan *</span>
                            </label>
                            <select name="company_id" required class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                                @foreach(\App\Models\Company::where('user_id', Auth::id())->orderBy('name')->get() as $cmpItem)
                                    <option value="{{ $cmpItem->id }}" {{ $application->company_id === $cmpItem->id ? 'selected' : '' }}>{{ $cmpItem->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="briefcase" class="w-3.5 h-3.5 text-blue-600"></i>
                                <span>Posisi Pekerjaan *</span>
                            </label>
                            <input type="text" name="position" value="{{ $application->position }}" required class="w-full px-4 py-3 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="tag" class="w-3.5 h-3.5 text-blue-600"></i>
                                <span>Status Lamaran *</span>
                            </label>
                            <select name="status" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                                @foreach(\App\Models\MasterOption::getByCategory('status', ['Incaran', 'Dilamar', 'Peninjauan HR', 'Wawancara', 'Wawancara User', 'Wawancara Akhir', 'Asesmen Teknis', 'Penawaran Kerja', 'Diterima', 'Ditolak']) as $stOpt)
                                    <option value="{{ $stOpt }}" {{ $application->status === $stOpt ? 'selected' : '' }}>{{ $stOpt }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="flag" class="w-3.5 h-3.5 text-blue-600"></i>
                                <span>Prioritas *</span>
                            </label>
                            <select name="priority" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                                <option value="Tinggi" {{ $application->priority === 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                                <option value="Sedang" {{ $application->priority === 'Sedang' ? 'selected' : '' }}>Sedang</option>
                                <option value="Rendah" {{ $application->priority === 'Rendah' ? 'selected' : '' }}>Rendah</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="globe" class="w-3.5 h-3.5 text-blue-600"></i>
                                <span>Sumber Informasi *</span>
                            </label>
                            <select name="source" onchange="toggleCustomSourceInput(this.value, 'edit_new_source_wrapper')" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                                @foreach(\App\Models\MasterOption::getByCategory('source', ['LinkedIn', 'Glints', 'Jobstreet', 'Website Perusahaan', 'Rekomendasi', 'WhatsApp', 'Kalibrr', 'Lainnya']) as $srcOpt)
                                    <option value="{{ $srcOpt }}" {{ $application->source === $srcOpt ? 'selected' : '' }}>{{ $srcOpt }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div id="edit_new_source_wrapper" class="hidden">
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="plus-circle" class="w-3.5 h-3.5 text-blue-600"></i>
                                <span>Ketik Nama Sumber Baru *</span>
                            </label>
                            <input type="text" name="new_source_name" placeholder="Misal: JobStreet Express / Disnaker" class="w-full px-4 py-3 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="clock" class="w-3.5 h-3.5 text-blue-600"></i>
                                <span>Tipe Pekerjaan *</span>
                            </label>
                            <select name="job_type" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                                <option value="Penuh Waktu" {{ $application->job_type === 'Penuh Waktu' ? 'selected' : '' }}>Penuh Waktu</option>
                                <option value="Kontrak" {{ $application->job_type === 'Kontrak' ? 'selected' : '' }}>Kontrak</option>
                                <option value="Magang" {{ $application->job_type === 'Magang' ? 'selected' : '' }}>Magang</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-blue-600"></i>
                                <span>Mode Kerja *</span>
                            </label>
                            <select name="work_type" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                                <option value="Jarak Jauh (WFH)" {{ $application->work_type === 'Jarak Jauh (WFH)' ? 'selected' : '' }}>Jarak Jauh (WFH)</option>
                                <option value="Hibrida (Hybrid)" {{ $application->work_type === 'Hibrida (Hybrid)' ? 'selected' : '' }}>Hibrida (Hybrid)</option>
                                <option value="Tatap Muka (WFO)" {{ $application->work_type === 'Tatap Muka (WFO)' ? 'selected' : '' }}>Tatap Muka (WFO)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="calendar" class="w-3.5 h-3.5 text-blue-600"></i>
                                <span>Tanggal Melamar *</span>
                            </label>
                            <input type="hidden" name="applied_date" id="show_applied_date" value="{{ $application->applied_date ? $application->applied_date->format('Y-m-d') : date('Y-m-d') }}">
                            <button type="button" onclick="openHeroUIDatePicker('show_applied_date')" class="w-full px-4 py-3 bg-slate-50/80 hover:bg-slate-100 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 flex items-center justify-between transition-all outline-none">
                                <span id="show_applied_date_display">{{ $application->applied_date ? $application->applied_date->format('d M Y') : date('d M Y') }}</span>
                                <i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i>
                            </button>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="banknote" class="w-3.5 h-3.5 text-blue-600"></i>
                                <span>Estimasi Gaji / Penawaran Gaji</span>
                            </label>
                            <input type="text" name="salary_range" value="{{ $application->salary_range ?? '' }}" oninput="formatRupiahInput(this)" placeholder="Ketik nominal misal: 5500000" class="w-full px-4 py-3 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                        </div>
                    </div>
                </div>

                <!-- Section 2: Interview Schedule & Meeting Link -->
                @php
                    $latestInv = $application->interviews->first();
                @endphp
                <div class="space-y-4 pt-2">
                    <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider flex items-center gap-1.5 pb-1 border-b border-slate-100">
                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-indigo-600"></i>
                        <span>Pengaturan Jadwal & Link Wawancara</span>
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="type" class="w-3.5 h-3.5 text-indigo-600"></i>
                                <span>Judul / Tahapan Wawancara</span>
                            </label>
                            <input type="text" name="interview_title" value="{{ $latestInv->title ?? '' }}" placeholder="Misal: Wawancara User & Tech Lead" class="w-full px-4 py-3 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all outline-none">
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="calendar" class="w-3.5 h-3.5 text-indigo-600"></i>
                                <span>Tanggal Wawancara</span>
                            </label>
                            <input type="hidden" name="interview_date" id="show_inv_date" value="{{ $latestInv && $latestInv->interview_date ? $latestInv->interview_date->format('Y-m-d') : date('Y-m-d') }}">
                            <button type="button" onclick="openHeroUIDatePicker('show_inv_date')" class="w-full px-4 py-3 bg-slate-50/80 hover:bg-slate-100 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 flex items-center justify-between transition-all outline-none">
                                <span id="show_inv_date_display">{{ $latestInv && $latestInv->interview_date ? $latestInv->interview_date->format('d M Y') : date('d M Y') }}</span>
                                <i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i>
                            </button>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="clock" class="w-3.5 h-3.5 text-indigo-600"></i>
                                <span>Waktu (WIB)</span>
                            </label>
                            <input type="hidden" name="interview_time" id="show_inv_time" value="{{ $latestInv && $latestInv->interview_date ? $latestInv->interview_date->format('H:i') : '10:00' }}">
                            <button type="button" onclick="openHeroUITimePicker('show_inv_time')" class="w-full px-4 py-3 bg-slate-50/80 hover:bg-slate-100 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 flex items-center justify-between transition-all outline-none">
                                <span id="show_inv_time_display">{{ $latestInv && $latestInv->interview_date ? $latestInv->interview_date->format('H:i') : '10:00' }} WIB</span>
                                <i data-lucide="clock" class="w-4 h-4 text-slate-400"></i>
                            </button>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="video" class="w-3.5 h-3.5 text-indigo-600"></i>
                                <span>Tipe Wawancara</span>
                            </label>
                            <select name="interview_type" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all outline-none">
                                <option value="Online / Virtual" {{ $latestInv && $latestInv->interview_type === 'Online / Virtual' ? 'selected' : '' }}>Online / Virtual (Google Meet / Zoom)</option>
                                <option value="Tatap Muka / WFO" {{ $latestInv && $latestInv->interview_type === 'Tatap Muka / WFO' ? 'selected' : '' }}>Tatap Muka / WFO (Kantor)</option>
                                <option value="Wawancara Telepon" {{ $latestInv && $latestInv->interview_type === 'Wawancara Telepon' ? 'selected' : '' }}>Wawancara Telepon</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="link" class="w-3.5 h-3.5 text-indigo-600"></i>
                                <span>Link Meeting Virtual</span>
                            </label>
                            <input type="url" name="meeting_link" value="{{ $latestInv->meeting_link ?? '' }}" placeholder="https://meet.google.com/xyz" class="w-full px-4 py-3 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all outline-none">
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeModal('editApplicationModal')" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-all">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
