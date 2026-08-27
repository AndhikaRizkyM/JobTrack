<x-app-layout>
    <x-slot name="title">Admin Portal Overview - JobTrack System</x-slot>

    <div class="space-y-6">
        <!-- Header Card -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20 shrink-0">
                    <i data-lucide="shield-alert" class="w-6 h-6 text-white"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Portal Administrator System</h1>
                        <span class="px-2.5 py-0.5 bg-blue-50 text-blue-700 border border-blue-200 text-[11px] font-bold rounded-full">
                            Admin Only
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Ringkasan statistik pengguna, lamaran global, dan manajemen master data sistem JobTrack.</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 flex items-center gap-2 transition-all hover:scale-[1.02] active:scale-[0.98]">
                    <i data-lucide="users" class="w-4 h-4 text-white"></i>
                    <span>Kelola Pengguna</span>
                </a>
                <a href="{{ route('admin.master-options.index') }}" class="px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 font-extrabold rounded-xl text-xs border border-slate-200 shadow-2xs flex items-center gap-2 transition-all">
                    <i data-lucide="sliders" class="w-4 h-4 text-blue-600"></i>
                    <span>Master Dropdown</span>
                </a>
            </div>
        </div>

        <!-- Metric Stat Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Users -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-2xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total User Didaftarkan</span>
                    <div class="p-2 rounded-xl bg-blue-50 text-blue-600">
                        <i data-lucide="users" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <span class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $totalUsers }}</span>
                    <span class="text-[11px] text-slate-400 font-medium block mt-0.5">Pengguna aktif</span>
                </div>
            </div>

            <!-- Total Applications -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-2xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Lamaran System</span>
                    <div class="p-2 rounded-xl bg-purple-50 text-purple-600">
                        <i data-lucide="briefcase" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <span class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $totalApplications }}</span>
                    <span class="text-[11px] text-slate-400 font-medium block mt-0.5">Seluruh pengguna</span>
                </div>
            </div>

            <!-- Total Companies -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-2xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Perusahaan</span>
                    <div class="p-2 rounded-xl bg-amber-50 text-amber-600">
                        <i data-lucide="building-2" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <span class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $totalCompanies }}</span>
                    <span class="text-[11px] text-slate-400 font-medium block mt-0.5">Master perusahaan</span>
                </div>
            </div>

            <!-- Total Interviews -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-2xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Wawancara</span>
                    <div class="p-2 rounded-xl bg-emerald-50 text-emerald-600">
                        <i data-lucide="calendar" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <span class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $totalInterviews }}</span>
                    <span class="text-[11px] text-slate-400 font-medium block mt-0.5">Sesi terjadwal</span>
                </div>
            </div>
        </div>

        <!-- Recent Users & Global Applications -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Users -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i data-lucide="users" class="w-4 h-4 text-blue-600"></i>
                        <h2 class="font-extrabold text-slate-900 text-sm">Pengguna Baru Terdaftar</h2>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="text-xs font-extrabold text-blue-600 hover:text-blue-700">Kelola →</a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($recentUsers as $usr)
                        <div class="py-3 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-blue-600 text-white flex items-center justify-center font-extrabold text-xs">
                                    {{ strtoupper(substr($usr->name, 0, 2)) }}
                                </div>
                                <div>
                                    <p class="font-extrabold text-xs text-slate-900">{{ $usr->name }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $usr->email }}</p>
                                </div>
                            </div>
                            @if($usr->is_admin)
                                <span class="px-2.5 py-0.5 bg-blue-50 text-blue-700 border border-blue-200 rounded-full text-[10px] font-bold">Admin</span>
                            @else
                                <span class="px-2.5 py-0.5 bg-slate-100 text-slate-600 rounded-full text-[10px] font-bold">User</span>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">Belum ada pengguna terdaftar.</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent Global Applications -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i data-lucide="globe" class="w-4 h-4 text-indigo-600"></i>
                        <h2 class="font-extrabold text-slate-900 text-sm">Aktivitas Lamaran Global System</h2>
                    </div>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($recentApplications as $appG)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="font-extrabold text-xs text-slate-900">{{ $appG->company->name ?? '-' }} - {{ $appG->position }}</p>
                                <p class="text-[11px] text-slate-400">Oleh: {{ $appG->user->name ?? 'User' }} ({{ $appG->created_at->format('d M Y') }})</p>
                            </div>
                            <span class="px-2.5 py-0.5 bg-blue-50 text-blue-700 border border-blue-200 rounded-full text-[10px] font-bold">
                                {{ $appG->status }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">Belum ada aktivitas lamaran.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
