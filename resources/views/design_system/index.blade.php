<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rizzkira Universal Design System & UI Kit Showcase</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'Plus Jakarta Sans', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        select.custom-select {
            appearance: none !important;
            -webkit-appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%232563eb' stroke-width='2.5'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 0.75rem center !important;
            background-size: 0.95rem 0.95rem !important;
            padding-right: 2.25rem !important;
        }
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        .dark ::-webkit-scrollbar-thumb { background: #334155; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 font-sans antialiased h-screen overflow-hidden flex flex-col">

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar Quick Jump Navigation -->
        <aside class="w-64 h-screen sticky top-0 bg-white dark:bg-slate-950 border-r border-slate-200/80 dark:border-slate-800 p-5 flex flex-col justify-between shrink-0 hidden md:flex overflow-y-auto z-40">
            <div>
                <!-- Brand Badge -->
                <div class="flex items-center gap-3 mb-8 px-1">
                    <div class="w-10 h-10 rounded-2xl bg-blue-600 flex items-center justify-center text-white font-extrabold text-xl shadow-lg shadow-blue-500/30">
                        R
                    </div>
                    <div>
                        <h1 class="font-extrabold text-base text-slate-900 dark:text-white tracking-tight font-heading">Rizzkira UI Kit</h1>
                        <p class="text-[11px] text-slate-500 font-medium">Design System v2.0</p>
                    </div>
                </div>

                <!-- Navigation List -->
                <nav class="space-y-1 text-sm font-medium">
                    <a href="#tokens" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-2xl text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-900 hover:text-blue-600 transition-all">
                        <span>🎨 Design Tokens</span>
                    </a>
                    <a href="#atoms" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-2xl text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-900 hover:text-blue-600 transition-all">
                        <span>🧪 Atom (Atoms Kit)</span>
                    </a>
                    <a href="#molecules" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-2xl text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-900 hover:text-blue-600 transition-all">
                        <span>🧬 Molekul (Molecules Kit)</span>
                    </a>
                    <a href="#organisms" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-2xl text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-900 hover:text-blue-600 transition-all">
                        <span>🦠 Organisme (Organisms Kit)</span>
                    </a>
                    <a href="#templates" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-2xl text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-900 hover:text-blue-600 transition-all">
                        <span>🏛️ Templat & Page Universal</span>
                    </a>
                </nav>
            </div>

            <!-- MANDATORY PERMANENT FOOTER CREDIT -->
            <div class="pt-4 border-t border-slate-200/80 dark:border-slate-800">
                <p class="text-xs text-slate-500 dark:text-slate-400 text-center font-medium">
                    Dibuat oleh <span class="font-bold text-slate-800 dark:text-slate-200">Andhika Rizky Mahardika</span>
                </p>
            </div>
        </aside>

        <!-- Main Content View Area -->
        <div class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">
            <!-- Header Bar -->
            <header class="sticky top-0 z-30 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800 px-6 py-3.5 flex items-center justify-between shadow-2xs">
                <div class="flex items-center gap-3">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white font-heading">Universal Design System UI Kit</h2>
                    <span class="px-2.5 py-0.5 text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300 rounded-full border border-blue-200 dark:border-blue-800">v2.0 Extended</span>
                </div>

                <!-- Controls & Dark Mode Switcher -->
                <div class="flex items-center gap-3">
                    <button onclick="toggleGlobalSearchModal()" class="hidden sm:flex items-center gap-2 px-3 py-1.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-600 dark:text-slate-300 text-xs font-medium rounded-xl transition-all cursor-pointer border border-slate-200 dark:border-slate-700">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>Cari Ctrl+K</span>
                    </button>

                    <button onclick="toggleDarkMode()" class="p-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-xl transition-all cursor-pointer border border-slate-200 dark:border-slate-700">
                        <svg id="moon-icon" class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <svg id="sun-icon" class="w-4 h-4 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    </button>
                </div>
            </header>

            <!-- Page Container Body -->
            <main class="flex-1 p-6 md:p-8 space-y-12 max-w-7xl">

                <!-- 1. DESIGN TOKENS -->
                <section id="tokens" class="space-y-6">
                    <div class="border-b border-slate-200 dark:border-slate-800 pb-3">
                        <h3 class="text-xl font-extrabold text-slate-900 dark:text-white font-heading">🎨 1. Design Tokens</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Dasar palet warna Royal Blue, tipografi Plus Jakarta Sans, standar kelengkungan, dan elevasi shadow.</p>
                    </div>

                    <!-- Colors Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-4">
                        <div class="p-4 bg-blue-600 rounded-2xl text-white shadow-md shadow-blue-500/30 space-y-1">
                            <p class="text-xs font-semibold opacity-80">Primary Royal</p>
                            <p class="font-bold text-sm">#2563EB</p>
                            <p class="text-[10px] opacity-70">bg-blue-600</p>
                        </div>
                        <div class="p-4 bg-blue-500 rounded-2xl text-white space-y-1">
                            <p class="text-xs font-semibold opacity-80">Primary Light</p>
                            <p class="font-bold text-sm">#3B82F6</p>
                            <p class="text-[10px] opacity-70">bg-blue-500</p>
                        </div>
                        <div class="p-4 bg-blue-50 border border-blue-200 text-blue-900 dark:bg-slate-800 dark:text-blue-300 dark:border-slate-700 rounded-2xl space-y-1">
                            <p class="text-xs font-semibold opacity-80">Accent Card</p>
                            <p class="font-bold text-sm">bg-blue-50</p>
                            <p class="text-[10px] opacity-70">Soft Container</p>
                        </div>
                        <div class="p-4 bg-slate-900 border border-slate-800 text-white rounded-2xl space-y-1">
                            <p class="text-xs font-semibold opacity-80">Dark Surface</p>
                            <p class="font-bold text-sm">#0F172A</p>
                            <p class="text-[10px] opacity-70">slate-900</p>
                        </div>
                        <div class="p-4 bg-emerald-600 text-white rounded-2xl space-y-1">
                            <p class="text-xs font-semibold opacity-80">Success</p>
                            <p class="font-bold text-sm">#10B981</p>
                            <p class="text-[10px] opacity-70">emerald-600</p>
                        </div>
                        <div class="p-4 bg-rose-600 text-white rounded-2xl space-y-1">
                            <p class="text-xs font-semibold opacity-80">Danger</p>
                            <p class="font-bold text-sm">#E11D48</p>
                            <p class="text-[10px] opacity-70">rose-600</p>
                        </div>
                    </div>
                </section>

                <!-- 2. ATOMS -->
                <section id="atoms" class="space-y-6">
                    <div class="border-b border-slate-200 dark:border-slate-800 pb-3">
                        <h3 class="text-xl font-extrabold text-slate-900 dark:text-white font-heading">🧪 2. Atom (Atoms UI Kit)</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Elemen terkecil: Tombol, badge status, penginputan kapsul, password toggle, dropdown kustom, dan toggle switch.</p>
                    </div>

                    <!-- Buttons Row -->
                    <div class="p-6 bg-white dark:bg-slate-950 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-4">
                        <div class="flex items-center justify-between">
                            <h4 class="text-sm font-bold uppercase tracking-wider text-slate-500">2.1 Varian Tombol & State</h4>
                            <button onclick="copyCode('code-buttons-blade')" class="px-3 py-1 text-xs font-semibold bg-blue-50 dark:bg-slate-800 text-blue-600 dark:text-blue-400 rounded-xl hover:bg-blue-100 transition-all cursor-pointer">📋 Salin HTML</button>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <button class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white font-semibold text-sm rounded-2xl shadow-md shadow-blue-500/20 transition-all duration-200 cursor-pointer flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Primary Button
                            </button>
                            <button class="px-5 py-2.5 bg-blue-50 hover:bg-blue-100 text-blue-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-blue-400 font-semibold text-sm rounded-2xl border border-blue-200/80 dark:border-slate-700 transition-all duration-200 cursor-pointer">
                                Secondary Button
                            </button>
                            <button class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 active:scale-[0.98] text-white font-semibold text-sm rounded-2xl shadow-md shadow-rose-500/20 transition-all duration-200 cursor-pointer">
                                Danger Button
                            </button>
                            <button class="px-4 py-2.5 text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white font-medium text-sm rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-all duration-200 cursor-pointer">
                                Ghost Button
                            </button>
                            <button disabled class="px-5 py-2.5 bg-blue-400 text-white font-semibold text-sm rounded-2xl flex items-center gap-2 cursor-not-allowed opacity-80">
                                <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                Loading...
                            </button>
                            <button class="p-2.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 rounded-2xl transition-all cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Badges Row -->
                    <div class="p-6 bg-white dark:bg-slate-950 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-4">
                        <div class="flex items-center justify-between">
                            <h4 class="text-sm font-bold uppercase tracking-wider text-slate-500">2.2 Badges & Status Indicators</h4>
                            <button onclick="copyCode('code-badges-blade')" class="px-3 py-1 text-xs font-semibold bg-blue-50 dark:bg-slate-800 text-blue-600 dark:text-blue-400 rounded-xl hover:bg-blue-100 transition-all cursor-pointer">📋 Salin HTML</button>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/80 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span> Selesai / Accepted
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 dark:bg-amber-950/80 dark:text-amber-300 border border-amber-200 dark:border-amber-800/60">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span> Wawancara / Diproses
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 dark:bg-rose-950/80 dark:text-rose-300 border border-rose-200 dark:border-rose-800/60">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-1.5"></span> Dibatalkan / Rejected
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-950/80 dark:text-blue-300 border border-blue-200 dark:border-blue-800/60">
                                Informasi Baru
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                                Draft
                            </span>
                        </div>
                    </div>

                    <!-- Input Controls Row -->
                    <div class="p-6 bg-white dark:bg-slate-950 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-4">
                        <div class="flex items-center justify-between">
                            <h4 class="text-sm font-bold uppercase tracking-wider text-slate-500">2.3 Input Controls, Password Toggle & Select</h4>
                            <button onclick="copyCode('code-inputs-blade')" class="px-3 py-1 text-xs font-semibold bg-blue-50 dark:bg-slate-800 text-blue-600 dark:text-blue-400 rounded-xl hover:bg-blue-100 transition-all cursor-pointer">📋 Salin HTML</button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1">Standard Input</label>
                                <input type="text" placeholder="Masukkan nama..." class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl text-slate-900 dark:text-slate-100 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600/30" />
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1">Password Toggle</label>
                                <div class="relative">
                                    <input id="password-demo-view" type="password" value="Rahasia123!" class="w-full px-4 py-2.5 pr-10 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl text-slate-900 dark:text-slate-100 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600/30" />
                                    <button type="button" onclick="togglePasswordVisibility('password-demo-view')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 cursor-pointer">👁️</button>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1">Custom Select</label>
                                <select class="custom-select w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl text-slate-900 dark:text-slate-100 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600/30">
                                    <option value="" disabled selected>-- Pilih Kategori --</option>
                                    <option value="1">Kategori SaaS Master</option>
                                    <option value="2">Kategori Management</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 3. MOLECULES -->
                <section id="molecules" class="space-y-6">
                    <div class="border-b border-slate-200 dark:border-slate-800 pb-3">
                        <h3 class="text-xl font-extrabold text-slate-900 dark:text-white font-heading">🧬 3. Molekul (Molecules UI Kit)</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Penggabungan atom: Form Fieldset, Pencarian `Ctrl+K`, dan input format Rupiah otomatis.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Molecule 1: Form Fieldset -->
                        <div class="p-6 bg-white dark:bg-slate-950 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-4">
                            <h4 class="text-sm font-bold uppercase tracking-wider text-slate-500">3.1 Form Fieldset & Validasi Text</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1">Nama Legal Entitas <span class="text-rose-500">*</span></label>
                                    <input type="text" placeholder="Contoh: PT Teknologi Utama" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl text-slate-900 dark:text-slate-100 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600/30" />
                                    <p class="text-xs text-slate-400 mt-1">Masukkan nama lengkap sesuai identitas publik.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Molecule 2: Format Rupiah Input -->
                        <div class="p-6 bg-white dark:bg-slate-950 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-4">
                            <h4 class="text-sm font-bold uppercase tracking-wider text-slate-500">3.2 Live Input Rupiah (Pemisah Titik Otomatis)</h4>
                            <div class="space-y-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">Ketikan Angka Nominal</label>
                                <input type="text" placeholder="Rp 0" oninput="formatRupiahInput(this)" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl text-slate-900 dark:text-slate-100 text-sm font-bold text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/30" />
                                <p class="text-xs text-slate-400">Format pemisah titik otomatis saat pengetikan.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 4. ORGANISMS -->
                <section id="organisms" class="space-y-6">
                    <div class="border-b border-slate-200 dark:border-slate-800 pb-3">
                        <h3 class="text-xl font-extrabold text-slate-900 dark:text-white font-heading">🦠 4. Organisme (Organisms UI Kit)</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Modul kompleks: Popover DatePicker Engine, Modal Pencarian Global, Modal Konfirmasi, dan Metric Cards.</p>
                    </div>

                    <!-- DatePicker Trigger & Live Popover Demo -->
                    <div class="p-6 bg-white dark:bg-slate-950 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-4">
                        <h4 class="text-sm font-bold uppercase tracking-wider text-slate-500">4.1 Rizzkira DatePicker Popover Engine (`rounded-[32px]`)</h4>
                        <div class="flex flex-wrap items-center gap-4">
                            <button onclick="toggleDatePickerModal()" class="px-5 py-2.5 bg-blue-600 text-white font-semibold text-sm rounded-2xl shadow-md shadow-blue-500/20 flex items-center gap-2 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Buka Popover DatePicker Engine</span>
                            </button>
                            <button onclick="toggleDeleteModal()" class="px-5 py-2.5 bg-rose-600 text-white font-semibold text-sm rounded-2xl shadow-md shadow-rose-500/20 flex items-center gap-2 cursor-pointer">
                                <span>Demo Modal Hapus</span>
                            </button>
                            <span id="selected-date-display" class="text-sm font-semibold text-slate-600 dark:text-slate-300">Belum ada tanggal dipilih</span>
                        </div>
                    </div>

                    <!-- Summary Cards Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <div class="p-5 bg-white dark:bg-slate-950 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-2xs space-y-2">
                            <div class="flex items-center justify-between text-slate-500">
                                <span class="text-xs font-bold uppercase tracking-wider">Total Entitas</span>
                                <span class="p-2 bg-blue-50 dark:bg-slate-900 text-blue-600 rounded-xl">📊</span>
                            </div>
                            <p class="text-3xl font-extrabold text-slate-900 dark:text-white font-heading">128</p>
                            <span class="text-xs text-emerald-600 font-semibold">↑ +14% bulan ini</span>
                        </div>
                        <div class="p-5 bg-white dark:bg-slate-950 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-2xs space-y-2">
                            <div class="flex items-center justify-between text-slate-500">
                                <span class="text-xs font-bold uppercase tracking-wider">Status Aktif</span>
                                <span class="p-2 bg-emerald-50 dark:bg-slate-900 text-emerald-600 rounded-xl">⚡</span>
                            </div>
                            <p class="text-3xl font-extrabold text-slate-900 dark:text-white font-heading">45</p>
                            <span class="text-xs text-slate-500">Sedang berjalan</span>
                        </div>
                        <div class="p-5 bg-white dark:bg-slate-950 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-2xs space-y-2">
                            <div class="flex items-center justify-between text-slate-500">
                                <span class="text-xs font-bold uppercase tracking-wider">Tingkat Sukses</span>
                                <span class="p-2 bg-amber-50 dark:bg-slate-900 text-amber-600 rounded-xl">🎯</span>
                            </div>
                            <p class="text-3xl font-extrabold text-slate-900 dark:text-white font-heading">92%</p>
                            <span class="text-xs text-emerald-600 font-semibold">Performa optimal</span>
                        </div>
                    </div>
                </section>

                <!-- 5. TEMPLATES & PAGES -->
                <section id="templates" class="space-y-6">
                    <div class="border-b border-slate-200 dark:border-slate-800 pb-3">
                        <h3 class="text-xl font-extrabold text-slate-900 dark:text-white font-heading">🏛️ 5. Templat Layout & Halaman Universal</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Arsitektur layout universal (App Shell) & templat halaman CRUD / Dashboard yang siap dipakai di website manapun.</p>
                    </div>

                    <!-- Universal CRUD Table Card Preview -->
                    <div class="bg-white dark:bg-slate-950 rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-2xs">
                        <div class="p-5 border-b border-slate-200/80 dark:border-slate-800 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <h4 class="font-bold text-base text-slate-900 dark:text-white font-heading">Universal CRUD Entity Table</h4>
                                <p class="text-xs text-slate-500">Contoh tampilan data tabel dengan aksi cepat.</p>
                            </div>
                            <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl shadow-xs transition-all cursor-pointer">
                                Tambah Data Baru
                            </button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50 dark:bg-slate-900/60 text-slate-500 dark:text-slate-400 text-xs font-bold uppercase tracking-wider">
                                    <tr>
                                        <th class="px-6 py-3.5">Nama Items</th>
                                        <th class="px-6 py-3.5">Kategori</th>
                                        <th class="px-6 py-3.5">Status</th>
                                        <th class="px-6 py-3.5 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800">
                                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/40 transition-all">
                                        <td class="px-6 py-4 font-semibold text-slate-900 dark:text-slate-100">Project Master Alpha</td>
                                        <td class="px-6 py-4 text-slate-500">SaaS Module</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">Aktif</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="text-blue-600 hover:underline font-semibold text-xs">Edit</button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/40 transition-all">
                                        <td class="px-6 py-4 font-semibold text-slate-900 dark:text-slate-100">CRM Enterprise Hub</td>
                                        <td class="px-6 py-4 text-slate-500">Customer Management</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300">Review</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="text-blue-600 hover:underline font-semibold text-xs">Edit</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- FOOTER -->
                <footer class="pt-8 border-t border-slate-200 dark:border-slate-800 text-center pb-8">
                    <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">
                        Rizzkira Universal Design System & Architecture Spec — Created by <span class="font-bold text-slate-800 dark:text-slate-200">Andhika Rizky Mahardika</span>
                    </p>
                </footer>
            </main>
        </div>
    </div>

    <!-- MODAL 1: DatePicker Popover Modal (rounded-[32px]) -->
    <div id="datepicker-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
        <div class="bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-[32px] p-6 max-w-sm w-full shadow-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h4 class="font-extrabold text-base text-slate-900 dark:text-white font-heading">Pilih Tanggal Universal</h4>
                <button onclick="toggleDatePickerModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">✕</button>
            </div>
            <!-- Calendar Days Header -->
            <div class="grid grid-cols-7 gap-1 text-center text-xs font-bold text-slate-400">
                <span>SEN</span><span>SEL</span><span>RAB</span><span>KAM</span><span>JUM</span><span>SAB</span><span>MIN</span>
            </div>
            <!-- Days Grid Sample -->
            <div class="grid grid-cols-7 gap-1 text-center text-sm">
                <span class="p-2 text-slate-300">28</span><span class="p-2 text-slate-300">29</span><span class="p-2 text-slate-300">30</span><span class="p-2 text-slate-300">31</span>
                <button onclick="selectDate(1)" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl">1</button>
                <button onclick="selectDate(2)" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl">2</button>
                <button onclick="selectDate(3)" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl">3</button>
                <button onclick="selectDate(14)" class="p-2 bg-blue-600 text-white font-bold rounded-xl shadow-md shadow-blue-500/30 scale-105">14</button>
                <button onclick="selectDate(15)" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl">15</button>
                <button onclick="selectDate(16)" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl">16</button>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button onclick="toggleDatePickerModal()" class="px-4 py-2 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL 2: Global Search Modal (Ctrl + K) -->
    <div id="globalsearch-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-start justify-center pt-20 p-4 hidden">
        <div class="bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-[32px] p-6 max-w-lg w-full shadow-2xl space-y-4">
            <div class="relative">
                <input type="text" placeholder="Cari apa saja... (Ketik minimal 2 karakter)" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl text-slate-900 dark:text-slate-100 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600/30" />
            </div>
            <div class="text-xs text-slate-400">Tekan <kbd class="px-1.5 py-0.5 bg-slate-100 dark:bg-slate-800 rounded">ESC</kbd> untuk keluar</div>
        </div>
    </div>

    <!-- MODAL 3: Delete Confirmation Modal -->
    <div id="delete-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
        <div class="bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-[32px] p-6 max-w-md w-full shadow-2xl space-y-4">
            <div class="flex items-center gap-3 text-rose-600">
                <div class="w-10 h-10 rounded-2xl bg-rose-100 dark:bg-rose-950/80 flex items-center justify-center font-bold text-lg">⚠️</div>
                <h4 class="font-extrabold text-base text-slate-900 dark:text-white font-heading">Konfirmasi Hapus Permanent</h4>
            </div>
            <p class="text-xs text-slate-500">Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="flex justify-end gap-2 pt-2">
                <button onclick="toggleDeleteModal()" class="px-4 py-2 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl cursor-pointer">Batal</button>
                <button onclick="toggleDeleteModal(); showToast('Data berhasil dihapus', 'danger');" class="px-4 py-2 bg-rose-600 text-white text-xs font-semibold rounded-xl cursor-pointer shadow-md shadow-rose-500/20">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <!-- Snippet Code Hidden References -->
    <div class="hidden">
        <textarea id="code-buttons-blade"><button class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-2xl shadow-md shadow-blue-500/20 transition-all flex items-center gap-2"><span>Primary Button</span></button></textarea>
        <textarea id="code-badges-blade"><span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span> Selesai</span></textarea>
        <textarea id="code-inputs-blade"><input type="text" placeholder="Masukkan nama..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 text-sm focus:ring-2 focus:ring-blue-600/30" /></textarea>
    </div>

    <!-- JavaScript Handlers -->
    <script>
        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
        }

        function formatRupiahInput(input) {
            let value = input.value;
            if (value.includes('-')) return;
            let numbersOnly = value.replace(/\D/g, '');
            if (!numbersOnly) { input.value = ''; return; }
            let formatted = numbersOnly.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            input.value = 'Rp ' + formatted;
        }

        function togglePasswordVisibility(inputId) {
            let input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
            } else {
                input.type = 'password';
            }
        }

        function toggleDatePickerModal() {
            document.getElementById('datepicker-modal').classList.toggle('hidden');
        }

        function selectDate(day) {
            document.getElementById('selected-date-display').innerText = 'Tanggal Terpilih: ' + day + ' Agustus 2026';
            toggleDatePickerModal();
            showToast('Tanggal ' + day + ' Agustus 2026 berhasil dipilih!');
        }

        function toggleGlobalSearchModal() {
            document.getElementById('globalsearch-modal').classList.toggle('hidden');
        }

        function toggleDeleteModal() {
            document.getElementById('delete-modal').classList.toggle('hidden');
        }

        function showToast(message, type = 'success') {
            let container = document.getElementById('toast-container');
            let toast = document.createElement('div');
            let bgClass = type === 'danger' ? 'bg-rose-600' : 'bg-blue-600';
            toast.className = bgClass + ' text-white text-xs font-semibold px-4 py-2.5 rounded-2xl shadow-xl transition-all duration-300 transform translate-y-2 opacity-0 pointer-events-auto';
            toast.innerText = message;
            container.appendChild(toast);
            setTimeout(() => {
                toast.classList.remove('translate-y-2', 'opacity-0');
            }, 10);
            setTimeout(() => {
                toast.classList.add('opacity-0');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        function copyCode(elementId) {
            let text = document.getElementById(elementId).value;
            navigator.clipboard.writeText(text).then(() => {
                showToast('Snippet HTML berhasil disalin ke clipboard!');
            });
        }

        window.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                toggleGlobalSearchModal();
            }
            if (e.key === 'Escape') {
                document.getElementById('datepicker-modal').classList.add('hidden');
                document.getElementById('globalsearch-modal').classList.add('hidden');
                document.getElementById('delete-modal').classList.add('hidden');
            }
        });
    </script>
</body>
</html>
