<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Lamaran Kerja - JobTrack</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS v4 & Lucide Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: #0f172a;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                color: black !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .page-break {
                page-break-before: always;
            }
            @page {
                size: A4 portrait;
                margin: 1.5cm;
            }
        }
    </style>
</head>
<body class="p-6 md:p-10 max-w-5xl mx-auto space-y-8">

    <!-- Top Action Bar (No Print) -->
    <div class="no-print flex items-center justify-between p-4 bg-slate-900 text-white rounded-2xl shadow-xl border border-slate-800">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center text-white font-bold">
                <i data-lucide="printer" class="w-5 h-5"></i>
            </div>
            <div>
                <h3 class="font-extrabold text-xs">Pratinjau Dokumen Cetak Minimalis</h3>
                <p class="text-[11px] text-slate-400">Gunakan dialog cetak browser untuk menyimpannya sebagai file PDF atau langsung mencetaknya.</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="window.close()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl text-xs transition-all">
                Tutup
            </button>
            <button onclick="window.print()" class="px-5 py-2 bg-blue-600 hover:bg-blue-500 text-white font-extrabold rounded-xl text-xs shadow-md transition-all flex items-center gap-2">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Official Document Header -->
    <div class="border-b-2 border-slate-900 pb-6 flex items-start justify-between">
        <div class="space-y-1">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-slate-900 text-white flex items-center justify-center font-extrabold text-sm">
                    JT
                </div>
                <span class="text-xl font-extrabold tracking-tight text-slate-900 uppercase">JobTrack</span>
            </div>
            <h1 class="text-lg font-bold text-slate-700">Laporan Rekapitulasi Pelacakan Lamaran Kerja</h1>
            <p class="text-xs text-slate-500">Dokumen Resmi Ringkasan Aktivitas Karir & Status Wawancara</p>
        </div>

        <div class="text-right text-xs space-y-1">
            <p class="font-extrabold text-slate-900">Kandidat: <span class="font-normal">{{ $user->name }}</span></p>
            <p class="text-slate-600">Email: {{ $user->email }}</p>
            <p class="text-slate-500">Dicetak Pada: <span class="font-semibold text-slate-800">{{ now()->translatedFormat('d F Y, H:i') }} WIB</span></p>
        </div>
    </div>

    <!-- KPI Summary Cards Grid (Minimalist Border Box) -->
    <div class="grid grid-cols-5 gap-3">
        <div class="border border-slate-300 p-3 rounded-xl text-center space-y-0.5">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Total Lamaran</span>
            <span class="text-xl font-extrabold text-slate-900 block">{{ $totalApplications }}</span>
        </div>
        <div class="border border-slate-300 p-3 rounded-xl text-center space-y-0.5">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Dalam Proses</span>
            <span class="text-xl font-extrabold text-blue-700 block">{{ $inProgressCount }}</span>
        </div>
        <div class="border border-slate-300 p-3 rounded-xl text-center space-y-0.5">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Sesi Wawancara</span>
            <span class="text-xl font-extrabold text-amber-700 block">{{ $interviewCount }}</span>
        </div>
        <div class="border border-slate-300 p-3 rounded-xl text-center space-y-0.5">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Diterima (Accepted)</span>
            <span class="text-xl font-extrabold text-emerald-700 block">{{ $acceptedCount }}</span>
        </div>
        <div class="border border-slate-300 p-3 rounded-xl text-center space-y-0.5">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Response Rate</span>
            <span class="text-xl font-extrabold text-purple-700 block">{{ $responseRate }}%</span>
        </div>
    </div>

    <!-- Detailed Applications Table -->
    <div class="space-y-3">
        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
            <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-900">Rincian Daftar Lamaran Pekerjaan</h2>
            <span class="text-xs text-slate-500 font-medium">Total: {{ $applications->count() }} Data</span>
        </div>

        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b-2 border-slate-900 text-slate-900 font-extrabold text-[11px]">
                    <th class="py-2.5 px-2 w-8">#</th>
                    <th class="py-2.5 px-2">Perusahaan</th>
                    <th class="py-2.5 px-2">Posisi & Varian CV</th>
                    <th class="py-2.5 px-2">Tgl Melamar</th>
                    <th class="py-2.5 px-2">Status Saat Ini</th>
                    <th class="py-2.5 px-2">Ekspektasi Gaji</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-800">
                @forelse($applications as $index => $app)
                    <tr class="hover:bg-slate-50">
                        <td class="py-2.5 px-2 font-bold text-slate-500 text-center">{{ $index + 1 }}</td>
                        <td class="py-2.5 px-2">
                            <span class="font-extrabold text-slate-900 block text-[11px]">{{ $app->company->name ?? 'N/A' }}</span>
                            <span class="text-[10px] text-slate-500">{{ $app->company->website ?? '-' }}</span>
                        </td>
                        <td class="py-2.5 px-2">
                            <span class="font-bold text-slate-800 block">{{ $app->position }}</span>
                            <span class="text-[10px] text-slate-500">CV: {{ $app->cv_version ?? 'Utama' }}</span>
                        </td>
                        <td class="py-2.5 px-2 font-medium text-slate-700 whitespace-nowrap">
                            {{ $app->applied_date ? $app->applied_date->format('d/m/Y') : '-' }}
                        </td>
                        <td class="py-2.5 px-2 font-bold">
                            @php
                                $statusClass = match(strtolower($app->status)) {
                                    'accepted', 'diterima' => 'text-emerald-700 font-extrabold',
                                    'interview', 'wawancara', 'wawancara user' => 'text-amber-700 font-extrabold',
                                    'rejected', 'ditolak' => 'text-rose-700',
                                    default => 'text-blue-700 font-bold'
                                };
                            @endphp
                            <span class="{{ $statusClass }} uppercase text-[10px]">{{ $app->status }}</span>
                        </td>
                        <td class="py-2.5 px-2 font-medium text-slate-700 whitespace-nowrap">
                            {{ $app->salary_range ?: '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-slate-400 font-medium italic">
                            Belum ada data lamaran pekerjaan yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Minimal Document Footer -->
    <div class="pt-8 border-t border-slate-300 text-center text-[10px] text-slate-500 space-y-1">
        <p class="font-semibold text-slate-700">Dokumen ini digenerate secara otomatis oleh sistem JobTrack Career Tracker Platform.</p>
        <p>© {{ date('Y') }} JobTrack - All rights reserved.</p>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
