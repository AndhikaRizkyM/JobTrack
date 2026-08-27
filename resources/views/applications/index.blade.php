<x-app-layout>
    <x-slot name="title">Daftar Lamaran Pekerjaan - JobTrack</x-slot>

    <div class="space-y-6">
        <!-- Header Bar & Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20 shrink-0">
                    <i data-lucide="briefcase" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Lamaran Pekerjaan</h1>
                        <span class="px-2.5 py-0.5 bg-slate-100 text-slate-700 border border-slate-200/80 text-[11px] font-bold rounded-full">
                            {{ $applications->count() }} Lamaran
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola dan pantau progres seluruh lamaran pekerjaan Anda secara fleksibel.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <!-- View Switcher Tabs -->
                <div class="flex items-center bg-slate-100 p-1 rounded-2xl text-xs font-semibold border border-slate-200/60">
                    <a href="{{ route('applications.index', array_merge(request()->query(), ['view' => 'kanban'])) }}" 
                       class="px-3 py-1.5 rounded-xl flex items-center gap-1.5 transition-all {{ $view === 'kanban' ? 'bg-white text-blue-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:text-slate-900' }}">
                        <i data-lucide="kanban" class="w-3.5 h-3.5"></i>
                        <span>Kanban</span>
                    </a>
                    <a href="{{ route('applications.index', array_merge(request()->query(), ['view' => 'table'])) }}" 
                       class="px-3 py-1.5 rounded-xl flex items-center gap-1.5 transition-all {{ $view === 'table' ? 'bg-white text-blue-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:text-slate-900' }}">
                        <i data-lucide="table" class="w-3.5 h-3.5"></i>
                        <span>Tabel</span>
                    </a>
                    <a href="{{ route('applications.index', array_merge(request()->query(), ['view' => 'grid'])) }}" 
                       class="px-3 py-1.5 rounded-xl flex items-center gap-1.5 transition-all {{ $view === 'grid' ? 'bg-white text-blue-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:text-slate-900' }}">
                        <i data-lucide="grid" class="w-3.5 h-3.5"></i>
                        <span>Kartu</span>
                    </a>
                </div>

                <!-- Print / PDF Report Button -->
                <button onclick="window.print()" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-2xl text-xs flex items-center gap-1.5 transition-all border border-slate-200/80 shadow-2xs">
                    <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-600"></i>
                    <span class="hidden sm:inline">Cetak Laporan / PDF</span>
                </button>

                <button onclick="openModal('quickAddModal')" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-2xl text-xs shadow-md shadow-blue-500/20 flex items-center justify-center gap-1.5 transition-all hover:scale-[1.02] active:scale-[0.98]">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>Tambah Lamaran</span>
                </button>
            </div>
        </div>

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('applications.index') }}" class="bg-white p-4 rounded-3xl border border-slate-200/80 shadow-2xs flex flex-wrap items-center gap-3">
            <input type="hidden" name="view" value="{{ $view }}">

            <div class="flex-1 min-w-48">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari posisi atau nama perusahaan..." class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
            </div>

            <div class="w-44">
                <select name="status" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\MasterOption::getByCategory('status', $statuses) as $st)
                        <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div class="w-40">
                <select name="priority" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                    <option value="">Semua Prioritas</option>
                    <option value="Tinggi" {{ $priority === 'Tinggi' || $priority === 'High' ? 'selected' : '' }}>Tinggi</option>
                    <option value="Sedang" {{ $priority === 'Sedang' || $priority === 'Medium' ? 'selected' : '' }}>Sedang</option>
                    <option value="Rendah" {{ $priority === 'Rendah' || $priority === 'Low' ? 'selected' : '' }}>Rendah</option>
                </select>
            </div>

            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl text-xs font-extrabold shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                Filter
            </button>
            @if($status || $priority || $search)
                <a href="{{ route('applications.index', ['view' => $view]) }}" class="px-4 py-2.5 bg-slate-100 text-slate-600 rounded-2xl text-xs font-bold hover:bg-slate-200 transition-all">
                    Reset Filter
                </a>
            @endif
        </form>

        <!-- VIEW MODE 1: KANBAN BOARD VIEW -->
        @if($view === 'kanban')
            @php
                $hasActiveFilter = !empty($status) || !empty($priority) || !empty($search);
            @endphp
            <div class="flex gap-4 overflow-x-auto pb-6">
                @foreach($statuses as $st)
                    @php
                        $badgeColors = [
                            'Incaran' => 'bg-slate-100 text-slate-700 border-slate-200',
                            'Dilamar' => 'bg-blue-50 text-blue-700 border-blue-200',
                            'Peninjauan HR' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                            'Wawancara' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'Wawancara User' => 'bg-amber-100 text-amber-800 border-amber-300',
                            'Wawancara Akhir' => 'bg-amber-200 text-amber-900 border-amber-400',
                            'Asesmen Teknis' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                            'Penawaran Kerja' => 'bg-purple-50 text-purple-700 border-purple-200',
                            'Diterima' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'Ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
                            'Dibatalkan' => 'bg-slate-200 text-slate-600 border-slate-300',
                        ];
                        $columnApps = $kanbanData[$st] ?? collect();

                        // Hide empty columns when searching or filtering unless explicitly selected
                        if ($hasActiveFilter && $columnApps->isEmpty() && (!empty($status) && $status !== $st)) {
                            continue;
                        }
                        if ($hasActiveFilter && $columnApps->isEmpty() && empty($status)) {
                            continue;
                        }
                    @endphp
                    <div class="w-72 shrink-0 bg-slate-100/70 p-3.5 rounded-2xl border border-slate-200/60 flex flex-col max-h-[75vh]">
                        <!-- Column Header -->
                        <div class="flex items-center justify-between mb-3 px-1">
                            <div class="flex items-center gap-2">
                                <span class="px-3 py-1 rounded-full text-xs font-bold border shadow-2xs {{ $badgeColors[$st] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                    {{ $st }}
                                </span>
                                <span class="px-2.5 py-0.5 bg-slate-100 text-slate-700 border border-slate-200/80 text-[11px] font-bold rounded-full shadow-2xs">
                                    {{ $columnApps->count() }}
                                </span>
                            </div>
                        </div>

                        <!-- Drop Zone Container -->
                        <div id="kanban-col-{{ Str::slug($st) }}" data-status="{{ $st }}" class="kanban-column flex-1 overflow-y-auto space-y-3 p-1 min-h-32">
                            @foreach($columnApps as $app)
                                <div data-id="{{ $app->id }}" class="kanban-card bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs hover:shadow-md cursor-grab active:cursor-grabbing transition-all space-y-3">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <h4 class="font-bold text-xs text-slate-900 leading-snug">{{ $app->company->name }}</h4>
                                            <p class="text-[11px] text-slate-500 font-medium leading-tight mt-0.5">{{ $app->position }}</p>
                                        </div>
                                        @php
                                            $pColors = [
                                                'Tinggi' => 'bg-rose-100 text-rose-700',
                                                'High' => 'bg-rose-100 text-rose-700',
                                                'Sedang' => 'bg-amber-100 text-amber-700',
                                                'Medium' => 'bg-amber-100 text-amber-700',
                                                'Rendah' => 'bg-slate-100 text-slate-600',
                                                'Low' => 'bg-slate-100 text-slate-600',
                                            ];
                                        @endphp
                                        <span class="text-[9px] font-extrabold uppercase px-2 py-0.5 rounded-md {{ $pColors[$app->priority] ?? 'bg-slate-100' }}">
                                            {{ $app->priority }}
                                        </span>
                                    </div>

                                    <!-- Quick Status Selector Dropdown inside Card -->
                                    <div class="pt-1">
                                        <select onchange="quickUpdateAppStatus({{ $app->id }}, this.value)" class="custom-select w-full rounded-2xl border border-blue-200/90 bg-blue-50/80 text-blue-900 font-extrabold text-xs py-2 pl-3.5 pr-8 focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all outline-none">
                                            @foreach(\App\Models\MasterOption::getByCategory('status', $statuses) as $stOption)
                                                <option value="{{ $stOption }}" {{ $app->status === $stOption ? 'selected' : '' }}>
                                                    Status: {{ $stOption }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="flex items-center justify-between text-[11px] text-slate-400 pt-2 border-t border-slate-100">
                                        <span class="flex items-center gap-1">
                                            <i data-lucide="calendar" class="w-3 h-3"></i>
                                            {{ $app->applied_date ? $app->applied_date->format('d M Y') : '-' }}
                                        </span>
                                        <a href="{{ route('applications.show', $app->id) }}" class="text-blue-600 font-semibold hover:underline flex items-center gap-0.5">
                                            Detail &rarr;
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

        <!-- VIEW MODE 2: TABLE VIEW -->
        @elseif($view === 'table')
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600 dark:text-slate-300">
                        <thead class="bg-slate-50 dark:bg-slate-800/80 border-b border-slate-200 dark:border-slate-700 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            <tr>
                                <th class="p-4">Perusahaan</th>
                                <th class="p-4">Posisi</th>
                                <th class="p-4">Tgl Melamar</th>
                                <th class="p-4">Status (Ubah Cepat)</th>
                                <th class="p-4">Prioritas</th>
                                <th class="p-4">Mode</th>
                                <th class="p-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse($applications as $app)
                                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition-all">
                                    <td class="p-4 font-bold text-slate-900 dark:text-slate-100">{{ $app->company->name }}</td>
                                    <td class="p-4 text-slate-800 dark:text-slate-200 font-medium">{{ $app->position }}</td>
                                    <td class="p-4 text-slate-600 dark:text-slate-400">{{ $app->applied_date->format('d M Y') }}</td>
                                    <td class="p-4">
                                        <select onchange="quickUpdateAppStatus({{ $app->id }}, this.value)" class="custom-select rounded-2xl border border-blue-200/90 dark:border-slate-700 bg-blue-50/80 dark:bg-slate-800 text-blue-900 dark:text-slate-100 font-extrabold text-xs py-2 pl-3.5 pr-8 focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all outline-none">
                                            @foreach(\App\Models\MasterOption::getByCategory('status', $statuses) as $stOption)
                                                <option value="{{ $stOption }}" {{ $app->status === $stOption ? 'selected' : '' }}>
                                                    {{ $stOption }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="p-4 font-semibold text-slate-700 dark:text-slate-300">{{ $app->priority }}</td>
                                    <td class="p-4 text-slate-500 dark:text-slate-400">{{ $app->work_type }}</td>
                                    <td class="p-4 text-right">
                                        <a href="{{ route('applications.show', $app->id) }}" class="px-3.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-xs shadow-2xs transition-all inline-block">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-8 text-center text-xs text-slate-400 dark:text-slate-500">Tidak ada lamaran pekerjaan ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        <!-- VIEW MODE 3: GRID CARD VIEW -->
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($applications as $app)
                    <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-2xs hover:shadow-md transition-all space-y-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="font-extrabold text-slate-900 dark:text-slate-100 text-base leading-tight">{{ $app->company->name }}</h3>
                                <p class="text-xs text-blue-600 dark:text-blue-400 font-semibold mt-0.5">{{ $app->position }}</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-extrabold uppercase tracking-wider bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200/80 dark:border-slate-700">
                                {{ $app->priority }}
                            </span>
                        </div>

                        <!-- Status Quick Selector -->
                        <div class="pt-1">
                            <select onchange="quickUpdateAppStatus({{ $app->id }}, this.value)" class="custom-select w-full rounded-2xl border border-blue-200/90 dark:border-slate-700 bg-blue-50/80 dark:bg-slate-800 text-blue-900 dark:text-slate-100 font-extrabold text-xs py-2 pl-3.5 pr-8 focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all outline-none">
                                @foreach(\App\Models\MasterOption::getByCategory('status', $statuses) as $stOption)
                                    <option value="{{ $stOption }}" {{ $app->status === $stOption ? 'selected' : '' }}>
                                        Status: {{ $stOption }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1.5 text-xs text-slate-500 dark:text-slate-400">
                            <div class="flex items-center gap-2">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400"></i>
                                <span>{{ $app->work_type }} • {{ $app->job_type }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i>
                                <span>Melamar: {{ $app->applied_date ? $app->applied_date->format('d M Y') : '-' }}</span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-slate-400 dark:text-slate-500">{{ $app->source }}</span>
                            <a href="{{ route('applications.show', $app->id) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-extrabold shadow-2xs transition-all">
                                Detail &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white dark:bg-slate-900 p-12 text-center rounded-3xl border border-slate-200/80 dark:border-slate-800 text-xs text-slate-400 dark:text-slate-500">
                        Belum ada lamaran pekerjaan. Tambah lamaran pertama Anda!
                    </div>
                @endforelse
            </div>
        @endif
    </div>

    <!-- Quick Status Update AJAX Handler Script -->
    <script>
        function quickUpdateAppStatus(appId, newStatus) {
            fetch(`/applications/${appId}/update-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ status: newStatus })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(`Status lamaran berhasil diubah menjadi '${newStatus}'!`);
                    location.reload();
                } else {
                    alert('Gagal mengubah status: ' + (data.error || 'Terjadi kesalahan'));
                }
            })
            .catch(err => {
                alert('Terjadi kesalahan koneksi.');
            });
        }

        @if($view === 'kanban')
        document.addEventListener('DOMContentLoaded', function() {
            const columns = document.querySelectorAll('.kanban-column');
            columns.forEach(col => {
                new Sortable(col, {
                    group: 'kanban',
                    animation: 150,
                    ghostClass: 'opacity-50',
                    onEnd: function (evt) {
                        const itemEl = evt.item;
                        const newStatus = evt.to.getAttribute('data-status');
                        const appId = itemEl.getAttribute('data-id');

                        fetch(`/applications/${appId}/update-status`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ status: newStatus })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                location.reload();
                            }
                        });
                    }
                });
            });
        });
        @endif
    </script>
</x-app-layout>
