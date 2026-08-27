<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'JobTrack') }} - Masuk / Daftar</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS & Lucide Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
    </style>
</head>
<body class="font-sans text-slate-900 antialiased min-h-screen bg-slate-50 flex items-center justify-center selection:bg-blue-600 selection:text-white">
    <div class="w-full min-h-screen flex flex-col lg:flex-row">
        
        <!-- Left Showcase Panel (Desktop Split Screen) -->
        <div class="hidden lg:flex lg:w-5/12 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 text-white p-12 xl:p-16 flex-col justify-between relative overflow-hidden shrink-0">
            <!-- Background Decorative Elements -->
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Top Brand Logo -->
            <div class="relative z-10">
                <a href="/" class="inline-flex items-center gap-3 bg-white/10 backdrop-blur-md px-4 py-2.5 rounded-2xl border border-white/20 hover:bg-white/20 transition-all">
                    <div class="w-8 h-8 rounded-xl bg-white text-blue-600 flex items-center justify-center font-black text-sm shadow-md">
                        <i data-lucide="briefcase" class="w-4 h-4 text-blue-600"></i>
                    </div>
                    <span class="font-extrabold text-base tracking-tight text-white">JobTrack</span>
                </a>
            </div>

            <!-- Middle Value Proposition -->
            <div class="relative z-10 space-y-6 my-auto py-8">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-500/30 border border-blue-400/30 text-blue-100 text-xs font-bold backdrop-blur-sm">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-blue-200"></i>
                    <span>Platform Pelacak Karir & Lamaran Kerja</span>
                </div>
                <h2 class="text-3xl xl:text-4xl font-extrabold text-white tracking-tight leading-tight">
                    Kelola Seluruh Peluang Karir Anda dalam Satu Tempat.
                </h2>
                <p class="text-blue-100/90 text-xs xl:text-sm font-medium leading-relaxed">
                    Pantau perkembangan status lamaran, atur pengingat wawancara, dan kelola berkas portofolio Anda secara terorganisir dan efisien.
                </p>

                <!-- Key Feature Highlights -->
                <div class="space-y-3 pt-4">
                    <div class="flex items-center gap-3 p-3 rounded-2xl bg-white/10 border border-white/10 backdrop-blur-sm">
                        <div class="w-8 h-8 rounded-xl bg-blue-500/40 flex items-center justify-center shrink-0">
                            <i data-lucide="kanban" class="w-4 h-4 text-white"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-extrabold text-white">Papan Kanban & Tabel</h4>
                            <p class="text-[11px] text-blue-100/80 font-medium">Pantau status lamaran dari Incaran hingga Diterima.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-3 rounded-2xl bg-white/10 border border-white/10 backdrop-blur-sm">
                        <div class="w-8 h-8 rounded-xl bg-blue-500/40 flex items-center justify-center shrink-0">
                            <i data-lucide="calendar" class="w-4 h-4 text-white"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-extrabold text-white">Agenda & Integrasi Kalender</h4>
                            <p class="text-[11px] text-blue-100/80 font-medium">Jadwal wawancara terhubung langsung ke Google Calendar.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright Footer (Locked by Backend Service) -->
            <div class="relative z-10">
                @authorFooter('guest')
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="w-full lg:w-7/12 flex items-center justify-center p-6 sm:p-12 md:p-16 bg-slate-50 md:bg-white min-h-screen">
            <div class="w-full max-w-md space-y-6 my-auto">
                <!-- Mobile Brand Header -->
                <div class="lg:hidden flex items-center justify-center gap-2.5 mb-2">
                    <div class="w-10 h-10 rounded-2xl bg-blue-600 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20">
                        <i data-lucide="briefcase" class="w-5 h-5"></i>
                    </div>
                    <span class="font-extrabold text-xl tracking-tight text-slate-900">JobTrack</span>
                </div>

                {{ $slot }}
            </div>
        </div>

    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
