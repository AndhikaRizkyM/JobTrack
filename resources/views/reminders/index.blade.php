<x-app-layout>
    <x-slot name="title">Pengingat Kegiatan - JobTrack</x-slot>

    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20 shrink-0">
                    <i data-lucide="bell" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Pengingat Kegiatan</h1>
                        <span class="px-2.5 py-0.5 bg-slate-100 text-slate-700 border border-slate-200/80 text-[11px] font-bold rounded-full">
                            {{ count($reminders) }} Tugas
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola pengingat follow-up HR, persiapan wawancara, dan tenggat waktu lamaran.</p>
                </div>
            </div>

            <button onclick="openModal('addReminderModal')" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 flex items-center justify-center gap-2 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Pengingat Baru</span>
            </button>
        </div>

        <!-- Reminders List Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($reminders as $rmd)
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-5 space-y-3 {{ $rmd->is_completed ? 'opacity-60 bg-slate-50/60' : '' }}">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-2.5">
                            <form action="{{ route('reminders.toggle', $rmd->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="p-1 rounded-lg {{ $rmd->is_completed ? 'text-emerald-600 bg-emerald-50' : 'text-slate-300 hover:text-emerald-600' }}">
                                    <i data-lucide="{{ $rmd->is_completed ? 'check-circle-2' : 'circle' }}" class="w-5 h-5"></i>
                                </button>
                            </form>
                            <div>
                                <h3 class="font-extrabold text-xs text-slate-900 {{ $rmd->is_completed ? 'line-through text-slate-500' : '' }}">{{ $rmd->title }}</h3>
                                <p class="text-[11px] text-slate-400 font-medium">{{ $rmd->reminder_date ? $rmd->reminder_date->format('d M Y') : 'HARI INI' }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-0.5 bg-blue-50 text-blue-700 border border-blue-200 text-[10px] font-bold rounded-full">
                            {{ $rmd->type }}
                        </span>
                    </div>

                    @if($rmd->jobApplication)
                        <div class="pl-8">
                            <a href="{{ route('applications.show', $rmd->job_application_id) }}" class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50/80 border border-blue-200/80 text-blue-700 text-[11px] font-bold rounded-xl hover:bg-blue-100 transition-all">
                                <i data-lucide="briefcase" class="w-3 h-3 text-blue-600"></i>
                                <span>{{ $rmd->jobApplication?->company?->name ?? 'Perusahaan' }} • {{ $rmd->jobApplication->position }}</span>
                            </a>
                        </div>
                    @endif

                    @if($rmd->description)
                        <p class="text-xs text-slate-600 pl-8">{{ $rmd->description }}</p>
                    @endif

                    <div class="pt-2 border-t border-slate-100 flex items-center justify-end">
                        <form action="{{ route('reminders.destroy', $rmd->id) }}" method="POST" onsubmit="return confirm('Hapus pengingat ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1 text-rose-500 hover:bg-rose-50 rounded-lg text-xs font-bold">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-8 rounded-3xl border border-slate-200/80 text-center text-xs text-slate-400">
                    Belum ada pengingat tugas. Silakan buat pengingat baru!
                </div>
            @endforelse
        </div>
    </div>

    <!-- ADD REMINDER MODAL -->
    <div id="addReminderModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4 md:p-6">
        <div class="bg-white w-full max-w-md rounded-[32px] shadow-2xl border border-slate-200/80 p-6 md:p-8 space-y-6">
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base tracking-tight">Tambah Pengingat Baru</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Catat tenggat waktu atau jadwal follow-up HR.</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('addReminderModal')" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-all shrink-0"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>

            <!-- Modal Form -->
            <form action="{{ route('reminders.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="building-2" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Pilih Perusahaan (Optional)</span>
                    </label>
                    <select id="reminder_company_id" onchange="handleReminderCompanyChange(this.value)" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                        <option value="">-- Tanpa Perusahaan Spesifik --</option>
                        @foreach($companies as $cmp)
                            <option value="{{ $cmp->id }}">{{ $cmp->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="reminder_app_wrapper" class="hidden">
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="briefcase" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Pilih Lamaran Pekerjaan</span>
                    </label>
                    <select name="job_application_id" id="reminder_application_id" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                        <option value="" disabled selected>-- Pilih Posisi Lamaran --</option>
                        @foreach($applications as $appItem)
                            <option value="{{ $appItem->id }}" data-company-id="{{ $appItem->company_id }}">{{ $appItem->company?->name ?? 'Perusahaan' }} - {{ $appItem->position }} ({{ $appItem->status }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="type" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Judul Pengingat *</span>
                    </label>
                    <input type="text" name="title" required placeholder="Misal: Follow up status wawancara dengan HR" class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="tag" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Tipe Pengingat *</span>
                    </label>
                    <select name="type" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                        <option value="Follow-up HR">Follow-up HR</option>
                        <option value="Persiapan Wawancara">Persiapan Wawancara</option>
                        <option value="Tenggat Waktu Lamaran">Tenggat Waktu Lamaran</option>
                        <option value="Asesmen Teknis">Asesmen Teknis</option>
                        <option value="Umum">Umum</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Tanggal Pengingat *</span>
                    </label>
                    <input type="hidden" name="reminder_date" id="rmd_date" value="{{ date('Y-m-d') }}">
                    <button type="button" onclick="openHeroUIDatePicker('rmd_date')" class="w-full px-4 py-2.5 bg-slate-50/80 hover:bg-slate-100 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 flex items-center justify-between transition-all outline-none">
                        <span id="rmd_date_display">{{ date('d M Y') }}</span>
                        <i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i>
                    </button>
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="file-text" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Catatan Deskripsi (Optional)</span>
                    </label>
                    <textarea name="description" rows="2" placeholder="Detail catatan..." class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-medium text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none resize-none"></textarea>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeModal('addReminderModal')" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-all">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">Simpan Pengingat</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function handleReminderCompanyChange(companyId) {
            const wrapper = document.getElementById('reminder_app_wrapper');
            const select = document.getElementById('reminder_application_id');
            const options = select.querySelectorAll('option');

            if (!companyId) {
                wrapper.classList.add('hidden');
                select.value = '';
                return;
            }

            let hasMatch = false;
            options.forEach(opt => {
                if (opt.value === '') {
                    opt.style.display = 'block';
                    return;
                }
                if (opt.getAttribute('data-company-id') == companyId) {
                    opt.style.display = 'block';
                    hasMatch = true;
                } else {
                    opt.style.display = 'none';
                }
            });

            wrapper.classList.remove('hidden');
            select.value = '';
        }
    </script>
</x-app-layout>
