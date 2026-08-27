<x-app-layout>
    <x-slot name="title">Analisis & Statistik Lamaran - JobTrack</x-slot>

    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-600 to-blue-700 text-white flex items-center justify-center font-bold shadow-md shadow-indigo-500/20 shrink-0">
                    <i data-lucide="bar-chart-3" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Analisis & Statistik Lamaran</h1>
                        <span class="px-2.5 py-0.5 bg-slate-100 text-slate-700 border border-slate-200/80 text-[11px] font-bold rounded-full">
                            Performa Karir
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Wawasan mendalam mengenai tren lamaran, rasio panggilan wawancara, dan distribusi status.</p>
                </div>
            </div>

            <a href="{{ route('reports.print') }}" target="_blank" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs flex items-center gap-2 transition-all shadow-md shadow-blue-500/20">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak Laporan Minimalis (PDF)</span>
            </a>
        </div>

        <!-- Metrics Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-2xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Melamar</span>
                    <div class="p-2 rounded-xl bg-blue-50 text-blue-600">
                        <i data-lucide="briefcase" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <span class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $totalApplications }}</span>
                    <span class="text-[11px] text-slate-400 font-medium block mt-0.5">Berkas dikirim</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-2xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Wawancara</span>
                    <div class="p-2 rounded-xl bg-purple-50 text-purple-600">
                        <i data-lucide="calendar" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <span class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $totalInterviews }}</span>
                    <span class="text-[11px] text-slate-400 font-medium block mt-0.5">Sesi wawancara</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-2xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Rasio Panggilan</span>
                    <div class="p-2 rounded-xl bg-amber-50 text-amber-600">
                        <i data-lucide="trending-up" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <span class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $interviewRate }}%</span>
                    <span class="text-[11px] text-slate-400 font-medium block mt-0.5">Konversi ke wawancara</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-2xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Rasio Diterima</span>
                    <div class="p-2 rounded-xl bg-emerald-50 text-emerald-600">
                        <i data-lucide="award" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <span class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $offerRate }}%</span>
                    <span class="text-[11px] text-slate-400 font-medium block mt-0.5">Keberhasilan tawaran</span>
                </div>
            </div>
        </div>

        <!-- Breakdown Charts Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Status Distribution -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
                <div class="flex items-center gap-2">
                    <i data-lucide="pie-chart" class="w-4 h-4 text-blue-600"></i>
                    <h2 class="font-extrabold text-slate-900 text-sm">Distribusi Status Lamaran</h2>
                </div>
                <div class="space-y-3">
                    @forelse($statusCounts as $st => $count)
                        @php
                            $pct = $totalApplications > 0 ? round(($count / $totalApplications) * 100) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs font-semibold text-slate-700 mb-1">
                                <span>{{ $st }}</span>
                                <span>{{ $count }} ({{ $pct }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">Belum ada data status.</p>
                    @endforelse
                </div>
            </div>

            <!-- Source Breakdown -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
                <div class="flex items-center gap-2">
                    <i data-lucide="globe" class="w-4 h-4 text-indigo-600"></i>
                    <h2 class="font-extrabold text-slate-900 text-sm">Efektivitas Sumber Melamar</h2>
                </div>
                <div class="space-y-3">
                    @forelse($sourceCounts as $src => $count)
                        @php
                            $pct = $totalApplications > 0 ? round(($count / $totalApplications) * 100) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs font-semibold text-slate-700 mb-1">
                                <span>{{ $src }}</span>
                                <span>{{ $count }} ({{ $pct }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">Belum ada data sumber melamar.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
