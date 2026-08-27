<x-app-layout>
    <x-slot name="title">Dashboard Pelacak Lamaran Kerja - JobTrack</x-slot>

    <div class="space-y-6">
        <!-- Header Card -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20 shrink-0">
                    <i data-lucide="layout-dashboard" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Selamat Datang Kembali!</h1>
                        <span class="px-2.5 py-0.5 bg-blue-50 text-blue-700 border border-blue-200/80 text-[11px] font-bold rounded-full">
                            Overview Utama
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Ringkasan statistik lamaran pekerjaan, agenda wawancara, dan tugas pengingat Anda.</p>
                </div>
            </div>

            <button onclick="openModal('quickAddModal')" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 flex items-center justify-center gap-2 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Tambah Lamaran Baru</span>
            </button>
        </div>

        <!-- Metric Stat Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Applications -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-2xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Lamaran</span>
                    <div class="p-2 rounded-xl bg-blue-50 text-blue-600">
                        <i data-lucide="briefcase" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <span class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $totalApplications }}</span>
                    <span class="text-[11px] text-slate-400 font-medium block mt-0.5">Lamaran terdaftar</span>
                </div>
            </div>

            <!-- Interviews -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-2xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Tahap Wawancara</span>
                    <div class="p-2 rounded-xl bg-purple-50 text-purple-600">
                        <i data-lucide="calendar" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <span class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $interviewCount }}</span>
                    <span class="text-[11px] text-slate-400 font-medium block mt-0.5">Sesi wawancara aktif</span>
                </div>
            </div>

            <!-- Accepted -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-2xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Tawaran & Diterima</span>
                    <div class="p-2 rounded-xl bg-emerald-50 text-emerald-600">
                        <i data-lucide="award" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <span class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $acceptedCount }}</span>
                    <span class="text-[11px] text-slate-400 font-medium block mt-0.5">Tawaran diterima</span>
                </div>
            </div>

            <!-- Response Rate -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-2xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Tingkat Respon</span>
                    <div class="p-2 rounded-xl bg-amber-50 text-amber-600">
                        <i data-lucide="trending-up" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <span class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $responseRate }}%</span>
                    <span class="text-[11px] text-slate-400 font-medium block mt-0.5">Rasio panggilan HR</span>
                </div>
            </div>
        </div>

        <!-- Content Grid: Recent Applications & Agenda -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Applications Table (2 Columns) -->
            <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i data-lucide="layers" class="w-4 h-4 text-blue-600"></i>
                        <h2 class="font-extrabold text-slate-900 text-sm">Lamaran Pekerjaan Terbaru</h2>
                    </div>
                    <a href="{{ route('applications.index') }}" class="text-xs font-extrabold text-blue-600 hover:text-blue-700">Lihat Semua →</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 rounded-xl">
                            <tr>
                                <th class="p-3 rounded-l-xl">Perusahaan & Posisi</th>
                                <th class="p-3">Sumber</th>
                                <th class="p-3">Status</th>
                                <th class="p-3 text-right rounded-r-xl">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentApplications as $appItem)
                                <tr class="hover:bg-slate-50/80 transition-all">
                                    <td class="p-3">
                                        <div class="font-extrabold text-slate-900 text-xs">{{ $appItem->company->name ?? '-' }}</div>
                                        <div class="text-slate-500 text-[11px]">{{ $appItem->position }}</div>
                                    </td>
                                    <td class="p-3 font-semibold text-slate-600">{{ $appItem->source }}</td>
                                    <td class="p-3">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200/80">
                                            {{ $appItem->status }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-right">
                                        <a href="{{ route('applications.show', $appItem->id) }}" class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg text-[11px] transition-all">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-6 text-center text-xs text-slate-400">Belum ada lamaran pekerjaan. Silakan buat lamaran baru!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Upcoming Agenda & Reminders Sidebar (1 Column) -->
            <div class="space-y-6">
                <!-- Upcoming Interviews -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i data-lucide="calendar" class="w-4 h-4 text-purple-600"></i>
                            <h2 class="font-extrabold text-slate-900 text-sm">Agenda Wawancara</h2>
                        </div>
                        <a href="{{ route('calendar.index') }}" class="text-xs font-extrabold text-blue-600 hover:text-blue-700">Kalender →</a>
                    </div>

                    <div class="space-y-3">
                        @forelse($upcomingInterviews as $inv)
                            <div class="p-3 bg-purple-50/50 border border-purple-100 rounded-2xl flex items-center justify-between">
                                <div>
                                    <p class="font-extrabold text-xs text-slate-900">{{ $inv->title }}</p>
                                    <p class="text-[11px] text-slate-500 font-medium">{{ $inv->interview_date->format('d M Y - H:i') }} WIB</p>
                                </div>
                                <span class="px-2 py-0.5 bg-purple-100 text-purple-700 text-[10px] font-bold rounded-full">
                                    {{ $inv->interview_type }}
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 text-center py-4">Tidak ada jadwal wawancara mendatang.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Pending Reminders -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i data-lucide="bell" class="w-4 h-4 text-amber-600"></i>
                            <h2 class="font-extrabold text-slate-900 text-sm">Pengingat Tugas</h2>
                        </div>
                        <a href="{{ route('reminders.index') }}" class="text-xs font-extrabold text-blue-600 hover:text-blue-700">Kelola →</a>
                    </div>

                    <div class="space-y-3">
                        @forelse($pendingReminders as $rmd)
                            <div class="p-3 bg-amber-50/50 border border-amber-100 rounded-2xl flex items-center justify-between">
                                <div>
                                    <p class="font-extrabold text-xs text-slate-900">{{ $rmd->title }}</p>
                                    <p class="text-[11px] text-slate-500 font-medium">{{ $rmd->reminder_date ? $rmd->reminder_date->format('d M Y') : 'HARI INI' }}</p>
                                </div>
                                <form action="{{ route('reminders.toggle', $rmd->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="p-1 text-slate-400 hover:text-emerald-600 font-bold" title="Tandai Selesai">
                                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 text-center py-4">Semua pengingat tugas telah selesai.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
