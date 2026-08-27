<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'JobTrack - Platform Pelacak Lamaran Kerja' }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS v4 & Lucide Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }

        /* Select Option Colors for Light and Dark Modes */
        select option {
            background-color: #ffffff;
            color: #0f172a;
        }
        html.dark select option {
            background-color: #0f172a !important;
            color: #f8fafc !important;
        }

        /* Custom Custom-Select Dropdown Styling */
        select.custom-select {
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%232563eb' stroke-width='2.5'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 0.75rem center !important;
            background-size: 0.95rem 0.95rem !important;
            padding-top: 0.65rem !important;
            padding-bottom: 0.65rem !important;
            padding-left: 0.95rem !important;
            padding-right: 2.25rem !important;
            line-height: 1.4 !important;
            cursor: pointer;
            box-sizing: border-box !important;
        }

        /* Dark Mode Global Theme Tokens & High Contrast Rules */
        html.dark, html.dark body {
            background-color: #0f172a !important;
            color: #f8fafc !important;
        }
        html.dark aside {
            background-color: #020617 !important;
            border-color: #1e293b !important;
        }
        /* Sidebar High-Contrast Links & Hover Rules */
        html.dark aside a {
            color: #94a3b8 !important;
        }
        html.dark aside a:hover {
            background-color: #1e293b !important;
            color: #ffffff !important;
        }
        html.dark aside a:hover i, html.dark aside a:hover span {
            color: #ffffff !important;
        }
        html.dark aside a.bg-blue-50 {
            background-color: rgba(37, 99, 235, 0.25) !important;
            color: #60a5fa !important;
            border: 1px solid rgba(96, 165, 250, 0.3) !important;
        }
        html.dark aside a.bg-blue-50 i, html.dark aside a.bg-blue-50 span {
            color: #60a5fa !important;
        }
        html.dark header {
            background-color: rgba(15, 23, 42, 0.95) !important;
            border-color: #1e293b !important;
        }
        /* Header Buttons Dark Mode & Hover Rules */
        html.dark header #themeToggleBtn {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
        }
        html.dark header #themeToggleBtn:hover {
            background-color: #334155 !important;
            border-color: #475569 !important;
        }
        html.dark header button[onclick*="salaryCalculatorModal"] {
            background-color: rgba(6, 78, 59, 0.4) !important;
            border-color: #065f46 !important;
            color: #a7f3d0 !important;
        }
        html.dark header button[onclick*="salaryCalculatorModal"]:hover {
            background-color: rgba(6, 78, 59, 0.8) !important;
            border-color: #10b981 !important;
            color: #ffffff !important;
        }
        html.dark .bg-white {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
        }
        /* High Contrast Text Rules */
        html.dark .text-slate-900, html.dark .text-slate-800, html.dark .text-slate-700, html.dark h1, html.dark h2, html.dark h3, html.dark h4 {
            color: #f8fafc !important;
        }
        html.dark .text-slate-600, html.dark .text-slate-500 {
            color: #cbd5e1 !important;
        }
        html.dark .text-slate-400 {
            color: #94a3b8 !important;
        }
        /* Sub-Container Backgrounds */
        html.dark .bg-slate-50, html.dark .bg-slate-100, html.dark .bg-slate-100\/80, html.dark .bg-slate-50\/80, html.dark .bg-slate-50\/70, html.dark .bg-slate-50\/60, html.dark .bg-slate-50\/50, html.dark .bg-slate-100\/70 {
            background-color: #0f172a !important;
            color: #f8fafc !important;
        }
        /* Colored Accent Card Tint Overrides */
        html.dark .bg-blue-50, html.dark .bg-blue-50\/80, html.dark .bg-blue-50\/70, html.dark .bg-blue-50\/60, html.dark .bg-blue-50\/50 {
            background-color: rgba(30, 58, 138, 0.4) !important;
            color: #bfdbfe !important;
        }
        html.dark .bg-indigo-50, html.dark .bg-indigo-50\/80, html.dark .bg-indigo-50\/60, html.dark .bg-indigo-50\/50 {
            background-color: rgba(49, 46, 129, 0.4) !important;
            color: #c7d2fe !important;
        }
        html.dark .bg-emerald-50, html.dark .bg-emerald-50\/80, html.dark .bg-emerald-50\/60, html.dark .bg-emerald-50\/50 {
            background-color: rgba(6, 78, 59, 0.4) !important;
            color: #a7f3d0 !important;
        }
        html.dark .bg-rose-50, html.dark .bg-rose-50\/80, html.dark .bg-rose-50\/60, html.dark .bg-rose-50\/50 {
            background-color: rgba(136, 19, 55, 0.4) !important;
            color: #fecdd3 !important;
        }
        html.dark .bg-amber-50, html.dark .bg-amber-50\/80, html.dark .bg-amber-50\/60, html.dark .bg-amber-50\/50 {
            background-color: rgba(120, 53, 15, 0.4) !important;
            color: #fde68a !important;
        }
        /* Border Overrides */
        html.dark .border-slate-200, html.dark .border-slate-200\/90, html.dark .border-slate-200\/80, html.dark .border-slate-200\/60, html.dark .border-slate-100, html.dark .border-slate-100\/80 {
            border-color: #334155 !important;
        }
        html.dark .border-blue-100, html.dark .border-blue-200, html.dark .border-blue-200\/90, html.dark .border-blue-200\/80, html.dark .border-blue-200\/60 {
            border-color: #1e40af !important;
        }
        html.dark .border-indigo-100, html.dark .border-indigo-200, html.dark .border-indigo-200\/60 {
            border-color: #3730a3 !important;
        }
        html.dark .border-emerald-100, html.dark .border-emerald-200, html.dark .border-emerald-200\/80 {
            border-color: #065f46 !important;
        }
        /* Inputs, Custom Select, Tables & Modals */
        html.dark select.custom-select, html.dark input, html.dark select, html.dark textarea, html.dark kbd, html.dark button[onclick*="openHeroUIDatePicker"], html.dark button[onclick*="openHeroUITimePicker"] {
            background-color: #0f172a !important;
            color: #f8fafc !important;
            border-color: #334155 !important;
        }
        html.dark button[onclick*="openHeroUIDatePicker"]:hover, html.dark button[onclick*="openHeroUITimePicker"]:hover {
            background-color: #1e293b !important;
        }
        html.dark table thead {
            background-color: #0f172a !important;
            border-color: #334155 !important;
        }
        html.dark table tbody tr:hover {
            background-color: #1e293b !important;
        }

        @media print {
            aside, header, button, .no-print, #quickAddModal, #globalSearchModal, #heroUIDatePickerModal, #heroUITimePickerModal, #salaryCalculatorModal {
                display: none !important;
            }
            body, main, div {
                background: white !important;
                color: black !important;
                overflow: visible !important;
                height: auto !important;
            }
            .shadow-xs, .shadow-2xs, .shadow-md, .shadow-2xl {
                box-shadow: none !important;
            }
        }
    </style>
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-slate-50 h-screen overflow-hidden text-slate-900 flex flex-col antialiased selection:bg-blue-500 selection:text-white">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar Navigation (Fixed Sticky) -->
        <aside class="w-64 h-screen sticky top-0 bg-white border-r border-slate-200/80 p-5 flex flex-col justify-between shrink-0 shadow-xs hidden md:flex overflow-y-auto">
            <div class="space-y-6">
                <!-- Brand Logo -->
                <div class="flex items-center gap-3 px-2 py-1">
                    <div class="w-10 h-10 rounded-2xl bg-blue-600 text-white flex items-center justify-center font-extrabold shadow-md shadow-blue-500/20">
                        <i data-lucide="briefcase" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="font-extrabold text-base tracking-tight text-slate-900 block leading-tight">JobTrack</span>
                        <span class="text-[10px] font-bold text-blue-600 uppercase tracking-widest block">Career Tracker</span>
                    </div>
                </div>

                <!-- Grouped Nav Links (UI/UX Best Practice Standard) -->
                <nav class="space-y-5 flex-1 overflow-y-auto pr-1 custom-scrollbar">
                    <!-- Group 1: Inti Pelacakan -->
                    <div class="space-y-1">
                        <span class="px-3 text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block mb-1.5">Navigasi Utama</span>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('applications.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('applications.*') ? 'bg-blue-50 text-blue-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i data-lucide="layers" class="w-4 h-4"></i>
                            <span>Lamaran Pekerjaan</span>
                        </a>
                        <a href="{{ route('companies.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('companies.*') ? 'bg-blue-50 text-blue-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i data-lucide="building-2" class="w-4 h-4"></i>
                            <span>Daftar Perusahaan</span>
                        </a>
                        <a href="{{ route('calendar.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('calendar.*') ? 'bg-blue-50 text-blue-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i data-lucide="calendar" class="w-4 h-4"></i>
                            <span>Kalender & Agenda</span>
                        </a>
                    </div>

                    <!-- Group 2: Persiapan & Alat Bantu -->
                    <div class="space-y-1">
                        <span class="px-3 text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block mb-1.5">Persiapan & Alat</span>
                        <a href="{{ route('interview-prep.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('interview-prep.*') ? 'bg-blue-50 text-blue-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i data-lucide="sparkles" class="w-4 h-4"></i>
                            <span>Persiapan Wawancara</span>
                        </a>
                        <a href="{{ route('message-templates.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('message-templates.*') ? 'bg-blue-50 text-blue-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i data-lucide="message-square-text" class="w-4 h-4"></i>
                            <span>Template Pesan HR</span>
                        </a>
                        <a href="{{ route('cover-letter-builder.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('cover-letter-builder.*') ? 'bg-blue-50 text-blue-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i data-lucide="file-text" class="w-4 h-4"></i>
                            <span>Generator Cover Letter</span>
                        </a>
                        <a href="{{ route('files.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('files.*') ? 'bg-blue-50 text-blue-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i data-lucide="folder-open" class="w-4 h-4"></i>
                            <span>Dokumen Pendukung</span>
                        </a>
                    </div>

                    <!-- Group 3: Analisis & Riwayat -->
                    <div class="space-y-1">
                        <span class="px-3 text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block mb-1.5">Analisis & Riwayat</span>
                        <a href="{{ route('offers.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('offers.*') ? 'bg-blue-50 text-blue-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i data-lucide="scale" class="w-4 h-4"></i>
                            <span>Perbandingan Penawaran</span>
                        </a>
                        <a href="{{ route('analytics.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('analytics.*') ? 'bg-blue-50 text-blue-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                            <span>Analisis & Statistik</span>
                        </a>
                        <a href="{{ route('reminders.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('reminders.*') ? 'bg-blue-50 text-blue-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i data-lucide="bell" class="w-4 h-4"></i>
                            <span>Pengingat</span>
                        </a>
                        <a href="{{ route('timeline.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('timeline.*') ? 'bg-blue-50 text-blue-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i data-lucide="activity" class="w-4 h-4"></i>
                            <span>Kronologi Aktivitas</span>
                        </a>
                    </div>

                    <!-- Group 4: Administrator Portal -->
                    @if(Auth::user() && Auth::user()->is_admin)
                        <div class="pt-3 space-y-1 border-t border-slate-100">
                            <span class="px-3 text-[10px] font-extrabold uppercase tracking-widest text-amber-600 block mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="crown" class="w-3.5 h-3.5 text-amber-500"></i>
                                <span>Administrator Portal</span>
                            </span>
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-amber-50 text-amber-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i data-lucide="shield" class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-amber-600' : '' }}"></i>
                                <span>Admin Panel</span>
                            </a>
                            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('admin.users.*') ? 'bg-amber-50 text-amber-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i data-lucide="users" class="w-4 h-4 {{ request()->routeIs('admin.users.*') ? 'text-amber-600' : '' }}"></i>
                                <span>Kelola Pengguna</span>
                            </a>
                            <a href="{{ route('admin.master-options.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('admin.master-options.*') ? 'bg-amber-50 text-amber-600 shadow-2xs font-extrabold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i data-lucide="sliders" class="w-4 h-4 {{ request()->routeIs('admin.master-options.*') ? 'text-amber-600' : '' }}"></i>
                                <span>Master Dropdown</span>
                            </a>
                        </div>
                    @endif
                </nav>
            </div>

            <!-- Profile & Logout -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2.5 overflow-hidden">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center font-extrabold text-xs shrink-0 shadow-2xs">
                        {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
                    </div>
                    <div class="truncate">
                        <p class="text-xs font-extrabold text-slate-900 truncate">{{ Auth::user()->name ?? 'User' }}</p>
                        <p class="text-[10px] text-slate-400 font-medium truncate">{{ Auth::user()->email ?? '' }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 rounded-xl hover:bg-rose-50 transition-all" title="Keluar">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area (Independent Scroll Container) -->
        <div class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">
            <!-- Top App Bar (Sticky Top) -->
            <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/80 px-6 py-3.5 flex items-center justify-between shadow-2xs">
                <div class="flex items-center gap-3">
                    <!-- Quick Global Search Button -->
                    <button onclick="openGlobalSearch()" class="flex items-center gap-2 px-3.5 py-2 bg-slate-100/80 hover:bg-slate-200/80 rounded-xl text-xs text-slate-500 font-medium transition-all border border-slate-200/60">
                        <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400"></i>
                        <span>Cari lamaran, perusahaan...</span>
                        <kbd class="px-1.5 py-0.5 bg-white rounded-md border border-slate-200 text-[10px] font-bold text-slate-400 ml-2 shadow-2xs">Ctrl K</kbd>
                    </button>
                </div>

                <div class="flex items-center gap-2.5">
                    <!-- Cetak Laporan Button -->
                    <a href="{{ route('reports.print') }}" target="_blank" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200/90 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-2xs">
                        <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-600"></i>
                        <span class="hidden sm:inline">Cetak Laporan</span>
                    </a>

                    <!-- Kalkulator Gaji Button -->
                    <button onclick="openModal('salaryCalculatorModal')" class="px-3 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/90 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-2xs">
                        <i data-lucide="calculator" class="w-3.5 h-3.5 text-emerald-600"></i>
                        <span class="hidden sm:inline">Kalkulator Gaji</span>
                    </button>

                    <!-- Dark Mode Toggle Button -->
                    <button id="themeToggleBtn" onclick="toggleDarkMode()" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs transition-all border border-slate-200/60" title="Ubah Tema (Terang/Gelap)">
                        <i data-lucide="moon" class="w-4 h-4 text-slate-600 dark:hidden"></i>
                        <i data-lucide="sun" class="w-4 h-4 text-amber-400 hidden dark:block"></i>
                    </button>

                    <!-- Lamaran Baru Button -->
                    <button onclick="openModal('quickAddModal')" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 flex items-center gap-1.5 transition-all hover:scale-[1.02] active:scale-[0.98]">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <span>Lamaran Baru</span>
                    </button>
                </div>
            </header>

            <!-- Success & Error Alert Messages -->
            @if(session('success'))
                <div class="mx-6 mt-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold rounded-2xl flex items-center justify-between shadow-2xs">
                    <div class="flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-600 font-bold">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="mx-6 mt-4 p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold rounded-2xl flex items-center justify-between shadow-2xs">
                    <div class="flex items-center gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-rose-600 font-bold">&times;</button>
                </div>
            @endif

            <!-- Main Page View Content -->
            <main class="flex-1 overflow-y-auto p-6 flex flex-col justify-between">
                <div>
                    {{ $slot }}
                </div>

                <!-- Protected Creator Footer (Locked by Backend Service) -->
                @authorFooter
            </main>
        </div>
    </div>

    <!-- QUICK ADD APPLICATION MODAL -->
    <div id="quickAddModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4 md:p-6">
        <div class="bg-white w-full max-w-2xl rounded-[32px] shadow-2xl border border-slate-200/80 p-6 md:p-8 space-y-6 max-h-[90vh] overflow-y-auto">
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="plus-circle" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base tracking-tight">Tambah Lamaran Pekerjaan Baru</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Isi formulir untuk mencatat lamaran pekerjaan ke dalam sistem.</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('quickAddModal')" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-all shrink-0"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>

            <!-- Modal Form -->
            <form action="{{ route('applications.store') }}" method="POST" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i data-lucide="building-2" class="w-3.5 h-3.5 text-blue-600"></i>
                            <span>Perusahaan *</span>
                        </label>
                        <select name="company_id" id="quick_company_id" onchange="toggleNewCompanyInput(this.value)" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                            <option value="" disabled selected>-- Pilih Perusahaan Terdaftar --</option>
                            @foreach(\App\Models\Company::where('user_id', Auth::id())->orderBy('name')->get() as $cmp)
                                <option value="{{ $cmp->id }}">{{ $cmp->name }}</option>
                            @endforeach
                            <option value="NEW">Tambah Perusahaan Baru</option>
                        </select>
                    </div>

                    <div id="new_company_wrapper" class="hidden space-y-3.5 md:col-span-2 bg-blue-50/60 p-4 rounded-2xl border border-blue-100/90 animate-in fade-in duration-200">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="building-2" class="w-3.5 h-3.5 text-blue-600"></i>
                                <span>Nama Perusahaan Baru *</span>
                            </label>
                            <input type="text" name="new_company_name" placeholder="Misal: PT Teknologi Utama Indonesia" class="w-full px-4 py-3 bg-white border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i data-lucide="factory" class="w-3.5 h-3.5 text-blue-600"></i>
                                <span>Industri Perusahaan (Optional)</span>
                            </label>
                            <input type="text" name="new_company_industry" placeholder="Misal: Teknologi Informasi, Software, E-Commerce" class="w-full px-4 py-3 bg-white border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i data-lucide="briefcase" class="w-3.5 h-3.5 text-blue-600"></i>
                            <span>Posisi Pekerjaan *</span>
                        </label>
                        <input type="text" name="position" required placeholder="Misal: Senior Backend Engineer" class="w-full px-4 py-3 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i data-lucide="globe" class="w-3.5 h-3.5 text-blue-600"></i>
                            <span>Sumber Informasi *</span>
                        </label>
                        <select name="source" onchange="toggleCustomSourceInput(this.value, 'quick_new_source_wrapper')" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                            @foreach(\App\Models\MasterOption::getByCategory('source', ['LinkedIn', 'Glints', 'Jobstreet', 'Website Perusahaan', 'Rekomendasi', 'WhatsApp', 'Kalibrr', 'Lainnya']) as $srcOpt)
                                <option value="{{ $srcOpt }}">{{ $srcOpt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="quick_new_source_wrapper" class="hidden">
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i data-lucide="plus-circle" class="w-3.5 h-3.5 text-blue-600"></i>
                            <span>Ketik Nama Sumber Baru *</span>
                        </label>
                        <input type="text" name="new_source_name" placeholder="Misal: JobStreet Express / Disnaker" class="w-full px-4 py-3 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i data-lucide="tag" class="w-3.5 h-3.5 text-blue-600"></i>
                            <span>Status Awal *</span>
                        </label>
                        <select name="status" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                            @foreach(\App\Models\MasterOption::getByCategory('status', ['Incaran', 'Dilamar', 'Peninjauan HR', 'Wawancara', 'Asesmen Teknis']) as $stOpt)
                                <option value="{{ $stOpt }}">{{ $stOpt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i data-lucide="flag" class="w-3.5 h-3.5 text-blue-600"></i>
                            <span>Prioritas *</span>
                        </label>
                        <select name="priority" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                            <option value="Tinggi">Tinggi</option>
                            <option value="Sedang">Sedang</option>
                            <option value="Rendah">Rendah</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i data-lucide="clock" class="w-3.5 h-3.5 text-blue-600"></i>
                            <span>Tipe Pekerjaan *</span>
                        </label>
                        <select name="job_type" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                            <option value="Penuh Waktu">Penuh Waktu</option>
                            <option value="Kontrak">Kontrak</option>
                            <option value="Magang">Magang</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-blue-600"></i>
                            <span>Mode Kerja *</span>
                        </label>
                        <select name="work_type" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                            <option value="Jarak Jauh (WFH)">Jarak Jauh (WFH)</option>
                            <option value="Hibrida (Hybrid)">Hibrida (Hybrid)</option>
                            <option value="Tatap Muka (WFO)">Tatap Muka (WFO)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-blue-600"></i>
                            <span>Tanggal Melamar *</span>
                        </label>
                        <input type="hidden" name="applied_date" id="quick_applied_date" value="{{ date('Y-m-d') }}">
                        <button type="button" onclick="openHeroUIDatePicker('quick_applied_date')" class="w-full px-4 py-3 bg-slate-50/80 hover:bg-slate-100 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 flex items-center justify-between transition-all outline-none">
                            <span id="quick_applied_date_display">{{ date('d M Y') }}</span>
                            <i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i>
                        </button>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i data-lucide="banknote" class="w-3.5 h-3.5 text-blue-600"></i>
                            <span>Estimasi Gaji / Penawaran Gaji (Optional)</span>
                        </label>
                        <input type="text" name="salary_range" oninput="formatRupiahInput(this)" placeholder="Ketik nominal misal: 5500000 atau 5500000 - 10000000" class="w-full px-4 py-3 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeModal('quickAddModal')" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-all">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">Simpan Lamaran</button>
                </div>
            </form>
        </div>
    </div>

    <!-- GLOBAL SEARCH MODAL -->
    <div id="globalSearchModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4 md:p-6">
        <div class="bg-white w-full max-w-xl rounded-[32px] shadow-2xl border border-slate-200/80 p-6 space-y-4">
            <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-2xl border border-slate-200/80">
                <i data-lucide="search" class="w-4 h-4 text-blue-600"></i>
                <input id="globalSearchInput" type="text" placeholder="Ketik kata kunci pencarian..." oninput="handleGlobalSearch(this.value)" class="w-full text-xs font-bold border-none focus:outline-none focus:ring-0 text-slate-900 placeholder-slate-400 bg-transparent">
                <button onclick="closeGlobalSearch()" class="px-2 py-1 bg-white border border-slate-200 rounded-lg text-[10px] font-extrabold text-slate-500 shadow-2xs">ESC</button>
            </div>
            <div id="searchResults" class="max-h-80 overflow-y-auto p-2 divide-y divide-slate-50">
                <div class="p-6 text-center text-xs text-slate-400">Mulai mengetik untuk mencari data...</div>
            </div>
        </div>
    </div>

    <!-- HEROUI DATEPICKER MODAL -->
    <div id="heroUIDatePickerModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[999] hidden items-center justify-center p-4">
        <div class="bg-white w-full max-w-[340px] rounded-[32px] shadow-2xl border border-slate-200/90 p-5 space-y-4 animate-in fade-in zoom-in-95 duration-200">
            <!-- Header -->
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <button type="button" onclick="heroUINavigateMonth(-1)" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center font-extrabold text-sm transition-all">&larr;</button>
                <div class="text-center">
                    <span id="heroUIMonthYearLabel" class="text-sm font-black text-slate-900 tracking-tight">Agustus 2026</span>
                </div>
                <button type="button" onclick="heroUINavigateMonth(1)" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center font-extrabold text-sm transition-all">&rarr;</button>
            </div>

            <!-- Weekdays Row -->
            <div class="grid grid-cols-7 gap-1 text-center">
                <span class="text-[10px] font-extrabold text-slate-400 tracking-wider">SEN</span>
                <span class="text-[10px] font-extrabold text-slate-400 tracking-wider">SEL</span>
                <span class="text-[10px] font-extrabold text-slate-400 tracking-wider">RAB</span>
                <span class="text-[10px] font-extrabold text-slate-400 tracking-wider">KAM</span>
                <span class="text-[10px] font-extrabold text-slate-400 tracking-wider">JUM</span>
                <span class="text-[10px] font-extrabold text-slate-400 tracking-wider">SAB</span>
                <span class="text-[10px] font-extrabold text-slate-400 tracking-wider text-rose-500">MIN</span>
            </div>

            <!-- Day Grid -->
            <div id="heroUIDayGrid" class="grid grid-cols-7 gap-1 text-center">
                <!-- Dynamic HeroUI Days -->
            </div>

            <!-- Footer Actions -->
            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                <button type="button" onclick="heroUISelectToday()" class="px-3 py-1.5 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-100 font-extrabold text-[11px] transition-all">Hari Ini</button>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="closeHeroUIDatePicker()" class="px-3 py-1.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-[11px] transition-all">Batal</button>
                    <button type="button" onclick="confirmHeroUIDatePicker()" class="px-4 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-[11px] shadow-sm shadow-blue-500/20 transition-all">Pilih</button>
                </div>
            </div>
        </div>
    </div>

    <!-- HEROUI TIMEPICKER MODAL -->
    <div id="heroUITimePickerModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[999] hidden items-center justify-center p-4">
        <div class="bg-white w-full max-w-[320px] rounded-[32px] shadow-2xl border border-slate-200/90 p-5 space-y-4 animate-in fade-in zoom-in-95 duration-200">
            <!-- Header Display with Manual Inputs -->
            <div class="text-center p-3 bg-slate-50 border border-slate-200/80 rounded-2xl space-y-1">
                <span class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400">Pilih / Ketik Waktu (WIB)</span>
                <div class="flex items-center justify-center gap-1.5">
                    <input type="text" id="heroUIInputHour" maxlength="2" placeholder="10" oninput="heroUIHandleManualHourInput(this)" class="w-14 h-11 text-center text-xl font-black text-slate-900 bg-white border border-slate-200/90 rounded-xl focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all">
                    <span class="text-xl font-black text-slate-400">:</span>
                    <input type="text" id="heroUIInputMinute" maxlength="2" placeholder="00" oninput="heroUIHandleManualMinuteInput(this)" class="w-14 h-11 text-center text-xl font-black text-slate-900 bg-white border border-slate-200/90 rounded-xl focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition-all">
                    <span class="text-xs font-extrabold text-slate-500 ml-1">WIB</span>
                </div>
            </div>

            <!-- 2 Side-by-Side Clean Scrollable Columns (Jam & Menit) -->
            <div class="grid grid-cols-2 gap-3 pt-1">
                <!-- Hours Column -->
                <div class="space-y-1.5 text-center">
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Jam</label>
                    <div id="heroUIHourGrid" class="max-h-44 overflow-y-auto space-y-1 pr-1 border border-slate-100 rounded-2xl p-1.5 bg-slate-50/50">
                        <!-- Dynamic Hours -->
                    </div>
                </div>

                <!-- Minutes Column -->
                <div class="space-y-1.5 text-center">
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Menit</label>
                    <div id="heroUIMinuteGrid" class="max-h-44 overflow-y-auto space-y-1 pr-1 border border-slate-100 rounded-2xl p-1.5 bg-slate-50/50">
                        <!-- Dynamic Minutes -->
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeHeroUITimePicker()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-xs transition-all">Batal</button>
                <button type="button" onclick="confirmHeroUITimePicker()" class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md shadow-blue-500/20 transition-all">Simpan Waktu</button>
            </div>
        </div>
    </div>

    <!-- SALARY CALCULATOR MODAL -->
    <div id="salaryCalculatorModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[999] hidden items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-[32px] shadow-2xl border border-slate-200/90 p-6 space-y-5 animate-in fade-in zoom-in-95 duration-200">
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="calculator" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base tracking-tight">Kalkulator Gaji Bersih</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Estimasi Take-Home Pay (Gaji Kotor - PPh21 - BPJS)</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('salaryCalculatorModal')" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-all shrink-0"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>

            <!-- Form Calculator -->
            <div class="space-y-4">
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="banknote" class="w-3.5 h-3.5 text-emerald-600"></i>
                        <span>Gaji Kotor Per Bulan (Gross Salary) *</span>
                    </label>
                    <input type="text" id="calc_gross_salary" oninput="formatRupiahInput(this); calculateNetSalary();" placeholder="Ketik nominal misal: 15000000" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10 transition-all outline-none">
                </div>

                <!-- Live Results Card -->
                <div class="bg-emerald-50/60 border border-emerald-200/80 rounded-2xl p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-slate-600 uppercase tracking-wider">Estimasi Take-Home Pay</span>
                        <span id="calc_net_result" class="text-lg font-black text-emerald-700">Rp 0</span>
                    </div>

                    <div class="pt-2 border-t border-emerald-200/60 space-y-1.5 text-xs text-slate-600">
                        <div class="flex justify-between">
                            <span>Estimasi PPh 21 (Pajak):</span>
                            <span id="calc_pph_result" class="font-bold text-rose-600">- Rp 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span>BPJS Ketenagakerjaan (2%):</span>
                            <span id="calc_bpjstk_result" class="font-bold text-amber-600">- Rp 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span>BPJS Kesehatan (1%):</span>
                            <span id="calc_bpjsks_result" class="font-bold text-amber-600">- Rp 0</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeModal('salaryCalculatorModal')" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-md shadow-emerald-500/20 transition-all">Selesai</button>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        // Dark Mode Toggle & Icon Switcher Engine
        function updateThemeToggleIcon() {
            const btn = document.getElementById('themeToggleBtn');
            if (!btn) return;
            const isDark = document.documentElement.classList.contains('dark');
            if (isDark) {
                // Dark Mode Active: Show Sun Icon (Matahari) to switch to Light Mode
                btn.innerHTML = '<i data-lucide="sun" class="w-4 h-4 text-amber-400"></i>';
                btn.setAttribute('title', 'Beralih ke Tema Terang (Matahari)');
            } else {
                // Light Mode Active: Show Moon Icon (Bulan) to switch to Dark Mode
                btn.innerHTML = '<i data-lucide="moon" class="w-4 h-4 text-slate-600"></i>';
                btn.setAttribute('title', 'Beralih ke Tema Gelap (Bulan)');
            }
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }

        function toggleDarkMode() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            updateThemeToggleIcon();
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateThemeToggleIcon();
        });

        // Net Salary Calculator Logic
        function calculateNetSalary() {
            let input = document.getElementById('calc_gross_salary');
            if (!input) return;
            let rawVal = input.value.replace(/\D/g, '');
            let gross = parseInt(rawVal) || 0;

            if (gross <= 0) {
                document.getElementById('calc_net_result').innerText = 'Rp 0';
                document.getElementById('calc_pph_result').innerText = '- Rp 0';
                document.getElementById('calc_bpjstk_result').innerText = '- Rp 0';
                document.getElementById('calc_bpjsks_result').innerText = '- Rp 0';
                return;
            }

            // Calculations
            let bpjsTK = Math.round(gross * 0.02);
            let bpjsKS = Math.round(gross * 0.01);
            let taxableYearly = (gross * 12) - 54000000; // PTKP default 54jt
            let pphYearly = taxableYearly > 0 ? Math.round(taxableYearly * 0.05) : 0;
            let pphMonthly = Math.round(pphYearly / 12);
            let net = gross - bpjsTK - bpjsKS - pphMonthly;
            if (net < 0) net = 0;

            document.getElementById('calc_net_result').innerText = 'Rp ' + net.toLocaleString('id-ID');
            document.getElementById('calc_pph_result').innerText = '- Rp ' + pphMonthly.toLocaleString('id-ID');
            document.getElementById('calc_bpjstk_result').innerText = '- Rp ' + bpjsTK.toLocaleString('id-ID');
            document.getElementById('calc_bpjsks_result').innerText = '- Rp ' + bpjsKS.toLocaleString('id-ID');
        }

        // HEROUI DATE & TIME PICKER SYSTEM ENGINE
        let heroUIActiveDateInput = null;
        let heroUIActiveTimeInput = null;
        let heroUICurrentDate = new Date();
        let heroUISelectedDate = new Date();
        let heroUISelectedHour = "10";
        let heroUISelectedMinute = "00";

        const HERO_MONTH_NAMES = [
            "Januari", "Februari", "Maret", "April", "Mei", "Juni", 
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];

        function openHeroUIDatePicker(inputId) {
            heroUIActiveDateInput = document.getElementById(inputId);
            if (!heroUIActiveDateInput) return;

            let val = heroUIActiveDateInput.value;
            if (val && val.match(/^\d{4}-\d{2}-\d{2}$/)) {
                let parts = val.split('-');
                heroUISelectedDate = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
                heroUICurrentDate = new Date(heroUISelectedDate.getFullYear(), heroUISelectedDate.getMonth(), 1);
            } else {
                heroUISelectedDate = new Date();
                heroUICurrentDate = new Date(heroUISelectedDate.getFullYear(), heroUISelectedDate.getMonth(), 1);
            }

            renderHeroUIDatePicker();
            document.getElementById('heroUIDatePickerModal').classList.remove('hidden');
            document.getElementById('heroUIDatePickerModal').classList.add('flex');
        }

        function closeHeroUIDatePicker() {
            document.getElementById('heroUIDatePickerModal').classList.add('hidden');
            document.getElementById('heroUIDatePickerModal').classList.remove('flex');
        }

        function heroUINavigateMonth(direction) {
            heroUICurrentDate.setMonth(heroUICurrentDate.getMonth() + direction);
            renderHeroUIDatePicker();
        }

        function renderHeroUIDatePicker() {
            const year = heroUICurrentDate.getFullYear();
            const month = heroUICurrentDate.getMonth();

            document.getElementById('heroUIMonthYearLabel').innerText = `${HERO_MONTH_NAMES[month]} ${year}`;

            const grid = document.getElementById('heroUIDayGrid');
            grid.innerHTML = '';

            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month + 1, 0);

            let startDayIndex = firstDay.getDay() - 1;
            if (startDayIndex < 0) startDayIndex = 6;

            const prevMonthLastDay = new Date(year, month, 0).getDate();

            for (let i = startDayIndex - 1; i >= 0; i--) {
                let dayNum = prevMonthLastDay - i;
                let btn = document.createElement('div');
                btn.className = "w-9 h-9 rounded-xl text-xs font-medium text-slate-300 flex items-center justify-center cursor-not-allowed";
                btn.innerText = dayNum;
                grid.appendChild(btn);
            }

            const today = new Date();

            for (let d = 1; d <= lastDay.getDate(); d++) {
                let dateObj = new Date(year, month, d);
                let btn = document.createElement('button');
                btn.type = 'button';

                let isSelected = heroUISelectedDate && 
                    dateObj.getFullYear() === heroUISelectedDate.getFullYear() &&
                    dateObj.getMonth() === heroUISelectedDate.getMonth() &&
                    dateObj.getDate() === heroUISelectedDate.getDate();

                let isToday = dateObj.getFullYear() === today.getFullYear() &&
                    dateObj.getMonth() === today.getMonth() &&
                    dateObj.getDate() === today.getDate();

                let classes = "w-9 h-9 rounded-xl text-xs font-bold transition-all flex items-center justify-center relative ";

                if (isSelected) {
                    classes += "bg-blue-600 text-white font-extrabold shadow-md shadow-blue-500/30 scale-105";
                } else if (isToday) {
                    classes += "border-2 border-blue-600 text-blue-600 font-extrabold hover:bg-blue-50";
                } else {
                    classes += "text-slate-700 hover:bg-slate-100 hover:text-slate-900";
                }

                btn.className = classes;
                btn.innerText = d;
                btn.onclick = function() {
                    heroUISelectedDate = new Date(year, month, d);
                    renderHeroUIDatePicker();
                };

                grid.appendChild(btn);
            }
        }

        function heroUISelectToday() {
            heroUISelectedDate = new Date();
            heroUICurrentDate = new Date(heroUISelectedDate.getFullYear(), heroUISelectedDate.getMonth(), 1);
            renderHeroUIDatePicker();
        }

        function confirmHeroUIDatePicker() {
            if (heroUIActiveDateInput && heroUISelectedDate) {
                let yyyy = heroUISelectedDate.getFullYear();
                let mm = String(heroUISelectedDate.getMonth() + 1).padStart(2, '0');
                let dd = String(heroUISelectedDate.getDate()).padStart(2, '0');
                let formattedStr = `${yyyy}-${mm}-${dd}`;
                
                heroUIActiveDateInput.value = formattedStr;
                
                let displayEl = document.getElementById(heroUIActiveDateInput.id + '_display');
                if (displayEl) {
                    let day = heroUISelectedDate.getDate();
                    let monthName = HERO_MONTH_NAMES[heroUISelectedDate.getMonth()];
                    displayEl.innerText = `${day} ${monthName} ${yyyy}`;
                }
            }
            closeHeroUIDatePicker();
        }

        // HEROUI TIME PICKER
        function openHeroUITimePicker(inputId) {
            heroUIActiveTimeInput = document.getElementById(inputId);
            if (!heroUIActiveTimeInput) return;

            let val = heroUIActiveTimeInput.value || "10:00";
            let parts = val.split(':');
            heroUISelectedHour = parts[0] ? parts[0].padStart(2, '0') : "10";
            heroUISelectedMinute = parts[1] ? parts[1].padStart(2, '0') : "00";

            renderHeroUITimePicker();
            document.getElementById('heroUITimePickerModal').classList.remove('hidden');
            document.getElementById('heroUITimePickerModal').classList.add('flex');
        }

        function closeHeroUITimePicker() {
            document.getElementById('heroUITimePickerModal').classList.add('hidden');
            document.getElementById('heroUITimePickerModal').classList.remove('flex');
        }

        function heroUIHandleManualHourInput(input) {
            let num = input.value.replace(/\D/g, '');
            if (num.length > 2) num = num.substring(0, 2);
            if (parseInt(num) > 23) num = "23";
            input.value = num;
            heroUISelectedHour = num.padStart(2, '0');
            renderHeroUITimeGridsOnly();
        }

        function heroUIHandleManualMinuteInput(input) {
            let num = input.value.replace(/\D/g, '');
            if (num.length > 2) num = num.substring(0, 2);
            if (parseInt(num) > 59) num = "59";
            input.value = num;
            heroUISelectedMinute = num.padStart(2, '0');
            renderHeroUITimeGridsOnly();
        }

        function renderHeroUITimePicker() {
            let hInput = document.getElementById('heroUIInputHour');
            let mInput = document.getElementById('heroUIInputMinute');
            if (hInput) hInput.value = heroUISelectedHour;
            if (mInput) mInput.value = heroUISelectedMinute;
            renderHeroUITimeGridsOnly();
        }

        function renderHeroUITimeGridsOnly() {
            const hourGrid = document.getElementById('heroUIHourGrid');
            if (hourGrid) {
                hourGrid.innerHTML = '';
                for (let h = 0; h < 24; h++) {
                    let hStr = String(h).padStart(2, '0');
                    let btn = document.createElement('button');
                    btn.type = 'button';
                    let isSel = (hStr === heroUISelectedHour);
                    btn.className = `w-full py-1.5 rounded-xl text-xs font-extrabold transition-all text-center ${isSel ? 'bg-blue-600 text-white shadow-sm shadow-blue-500/20 scale-[1.02]' : 'text-slate-700 hover:bg-slate-200/70'}`;
                    btn.innerText = hStr; // Pure numbers e.g. 00, 01, 21
                    btn.onclick = function() {
                        heroUISelectedHour = hStr;
                        renderHeroUITimePicker();
                    };
                    hourGrid.appendChild(btn);
                }
            }

            const minuteGrid = document.getElementById('heroUIMinuteGrid');
            if (minuteGrid) {
                minuteGrid.innerHTML = '';
                const minutes = ["00", "05", "10", "15", "20", "25", "30", "35", "40", "45", "50", "55"];
                minutes.forEach(mStr => {
                    let btn = document.createElement('button');
                    btn.type = 'button';
                    let isSel = (mStr === heroUISelectedMinute);
                    btn.className = `w-full py-1.5 rounded-xl text-xs font-extrabold transition-all text-center ${isSel ? 'bg-blue-600 text-white shadow-sm shadow-blue-500/20 scale-[1.02]' : 'text-slate-700 hover:bg-slate-200/70'}`;
                    btn.innerText = mStr; // Pure numbers e.g. 00, 05, 58
                    btn.onclick = function() {
                        heroUISelectedMinute = mStr;
                        renderHeroUITimePicker();
                    };
                    minuteGrid.appendChild(btn);
                });
            }
        }

        function confirmHeroUITimePicker() {
            if (heroUIActiveTimeInput) {
                let hh = String(heroUISelectedHour || "10").padStart(2, '0');
                let mm = String(heroUISelectedMinute || "00").padStart(2, '0');
                let formattedTime = `${hh}:${mm}`;
                heroUIActiveTimeInput.value = formattedTime;

                let displayEl = document.getElementById(heroUIActiveTimeInput.id + '_display');
                if (displayEl) {
                    displayEl.innerText = `${formattedTime} WIB`;
                }
            }
            closeHeroUITimePicker();
        }

        // Automatic Rupiah Currency Formatter
        function formatRupiahInput(input) {
            let value = input.value;
            if (value.includes('-')) {
                let parts = value.split('-');
                let formattedParts = parts.map(part => {
                    let numbersOnly = part.replace(/\D/g, '');
                    if (!numbersOnly) return '';
                    return 'Rp ' + numbersOnly.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                });
                input.value = formattedParts.join(' - ');
            } else {
                let numbersOnly = value.replace(/\D/g, '');
                if (!numbersOnly) {
                    input.value = '';
                    return;
                }
                let formatted = numbersOnly.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                input.value = 'Rp ' + formatted;
            }
        }

        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.getElementById(id).classList.add('flex');
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.getElementById(id).classList.remove('flex');
        }

        function toggleNewCompanyInput(val) {
            const wrapper = document.getElementById('new_company_wrapper');
            if (val === 'NEW') {
                wrapper.classList.remove('hidden');
            } else {
                wrapper.classList.add('hidden');
            }
        }

        function toggleCustomSourceInput(val, wrapperId) {
            const wrapper = document.getElementById(wrapperId);
            if (wrapper) {
                if (val === 'Lainnya' || val === 'NEW') {
                    wrapper.classList.remove('hidden');
                } else {
                    wrapper.classList.add('hidden');
                }
            }
        }

        // Global Search
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                openGlobalSearch();
            }
            if (e.key === 'Escape') {
                closeGlobalSearch();
            }
        });

        function openGlobalSearch() {
            document.getElementById('globalSearchModal').classList.remove('hidden');
            document.getElementById('globalSearchModal').classList.add('flex');
            document.getElementById('globalSearchInput').focus();
        }

        function closeGlobalSearch() {
            document.getElementById('globalSearchModal').classList.add('hidden');
            document.getElementById('globalSearchModal').classList.remove('flex');
        }

        let searchTimeout;
        function handleGlobalSearch(query) {
            clearTimeout(searchTimeout);
            const container = document.getElementById('searchResults');
            if (query.trim().length < 2) {
                container.innerHTML = '<div class="p-6 text-center text-xs text-slate-400">Mulai mengetik untuk mencari data...</div>';
                return;
            }

            searchTimeout = setTimeout(() => {
                fetch(`/global-search?q=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.results.length === 0) {
                            container.innerHTML = '<div class="p-6 text-center text-xs text-slate-400">Tidak ada hasil ditemukan.</div>';
                            return;
                        }
                        let html = '';
                        data.results.forEach(item => {
                            html += `
                                <a href="${item.url}" class="p-3 hover:bg-slate-50 rounded-2xl flex items-center justify-between transition-all block">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 rounded-xl bg-blue-50 text-blue-600 font-extrabold text-xs">
                                            ${item.category}
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-slate-900">${item.title}</p>
                                            <p class="text-[11px] text-slate-500">${item.subtitle}</p>
                                        </div>
                                    </div>
                                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
                                </a>
                            `;
                        });
                        container.innerHTML = html;
                        lucide.createIcons();
                    });
            }, 250);
        }
    </script>
</body>
</html>
