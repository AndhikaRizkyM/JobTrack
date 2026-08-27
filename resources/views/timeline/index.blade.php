<x-app-layout>
    <x-slot name="title">Kronologi Aktivitas Lamaran - JobTrack</x-slot>

    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20 shrink-0">
                    <i data-lucide="activity" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Kronologi Aktivitas Lamaran</h1>
                        <span class="px-2.5 py-0.5 bg-slate-100 text-slate-700 border border-slate-200/80 text-[11px] font-bold rounded-full">
                            Timeline Log
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Rekam jejak otomatis seluruh perubahan status, pengiriman berkas, dan sesi wawancara.</p>
                </div>
            </div>
        </div>

        <!-- Timeline Feed Card -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-6 space-y-6">
            <div class="relative pl-6 space-y-8 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                @forelse($timelines as $tl)
                    <div class="relative">
                        <div class="absolute -left-[23px] top-1 w-3.5 h-3.5 rounded-full bg-blue-600 ring-4 ring-blue-50"></div>
                        <div class="p-4 bg-slate-50 border border-slate-100 rounded-2xl space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <h3 class="font-extrabold text-xs text-slate-900">{{ $tl->jobApplication->company->name ?? '-' }} - {{ $tl->jobApplication->position ?? '' }}</h3>
                                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-[10px] font-bold rounded-full">
                                        {{ $tl->source }}
                                    </span>
                                </div>
                                <span class="text-[10px] text-slate-400 font-medium">{{ $tl->date ? $tl->date->format('d M Y H:i') : '' }}</span>
                            </div>
                            <h4 class="font-bold text-xs text-slate-800">{{ $tl->title }}</h4>
                            <p class="text-xs text-slate-600">{{ $tl->description }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-8">Belum ada riwayat aktivitas kronologi.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
