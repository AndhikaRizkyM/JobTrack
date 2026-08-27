<x-app-layout>
    <x-slot name="title">{{ $company->name }} - JobTrack</x-slot>

    <div class="space-y-8">
        <div>
            <a href="{{ route('companies.index') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-600 flex items-center gap-1.5 transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Daftar Perusahaan</span>
            </a>
        </div>

        <!-- Company Header Card -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-blue-600 text-white font-extrabold flex items-center justify-center text-2xl shadow-lg shadow-blue-500/20">
                    {{ strtoupper(substr($company->name, 0, 2)) }}
                </div>
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $company->name }}</h1>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">{{ $company->industry ?? 'Industri Umum' }} • {{ $company->address ?? 'Alamat Belum Diiisi' }}</p>
                    @if($company->website)
                        <a href="{{ $company->website }}" target="_blank" class="text-xs text-blue-600 font-semibold hover:underline inline-flex items-center gap-1 mt-1">
                            <span>{{ $company->website }}</span>
                            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                        </a>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button onclick="openModal('quickAddModal')" class="px-4 py-2.5 bg-blue-600 text-white font-bold rounded-xl text-xs shadow-md shadow-blue-500/20">
                    Tambah Lamaran di Perusahaan Ini
                </button>
            </div>
        </div>

        <!-- List of Job Applications for this Company -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-xs space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-slate-900 text-lg">Daftar Lamaran di {{ $company->name }}</h3>
                    <p class="text-xs text-slate-500">Seluruh posisi yang pernah Anda lamar di perusahaan ini</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($company->jobApplications as $app)
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/60 flex items-center justify-between gap-4">
                        <div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">
                                {{ $app->status }}
                            </span>
                            <h4 class="font-extrabold text-sm text-slate-900 mt-1">{{ $app->position }}</h4>
                            <p class="text-xs text-slate-500 mt-0.5">Melamar: {{ $app->applied_date->format('d M Y') }} • {{ $app->work_type }}</p>
                        </div>
                        <a href="{{ route('applications.show', $app->id) }}" class="px-3.5 py-2 bg-white text-blue-600 font-bold rounded-xl text-xs border border-slate-200 hover:bg-blue-50 shadow-xs">
                            Detail &rarr;
                        </a>
                    </div>
                @empty
                    <p class="col-span-full py-8 text-center text-xs text-slate-400">Belum ada posisi yang dilamar di perusahaan ini.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
