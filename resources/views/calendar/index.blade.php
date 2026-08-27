<x-app-layout>
    <x-slot name="title">Kalender & Agenda Wawancara - JobTrack</x-slot>

    <style>
        /* FullCalendar Custom Theme Styles */
        .fc {
            --fc-border-color: #f1f5f9;
            --fc-button-text-color: #475569;
            --fc-button-bg-color: #ffffff;
            --fc-button-border-color: #e2e8f0;
            --fc-button-hover-bg-color: #f8fafc;
            --fc-button-hover-border-color: #cbd5e1;
            --fc-button-active-bg-color: #2563eb;
            --fc-button-active-border-color: #2563eb;
            --fc-today-bg-color: #eff6ff;
            font-family: inherit;
        }

        .fc .fc-toolbar-title {
            font-size: 1.125rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
        }

        .fc .fc-button {
            border-radius: 0.75rem !important;
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            padding: 0.4rem 0.8rem !important;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            transition: all 0.15s ease-in-out;
        }

        /* Segmented Control Switcher (On-Off Pill Toggle) for Month / Week buttons */
        .fc-toolbar-chunk:last-child .fc-button-group {
            background-color: #f1f5f9;
            padding: 3px;
            border-radius: 9999px !important;
            border: 1px solid #e2e8f0;
            display: inline-flex;
            gap: 2px;
        }

        .fc-toolbar-chunk:last-child .fc-button-group .fc-button {
            border-radius: 9999px !important;
            border: none !important;
            background-color: transparent !important;
            color: #64748b !important;
            font-weight: 700 !important;
            box-shadow: none !important;
            margin: 0 !important;
            padding: 0.4rem 0.9rem !important;
        }

        .fc-toolbar-chunk:last-child .fc-button-group .fc-button-active {
            background-color: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 2px 4px 0 rgba(37, 99, 235, 0.2) !important;
        }

        /* High-Contrast FullCalendar Rules in Dark Mode */
        html.dark .fc {
            --fc-border-color: #334155 !important;
            --fc-button-text-color: #f8fafc !important;
            --fc-button-bg-color: #1e293b !important;
            --fc-button-border-color: #334155 !important;
            --fc-button-hover-bg-color: #334155 !important;
            --fc-button-hover-border-color: #475569 !important;
            --fc-button-active-bg-color: #2563eb !important;
            --fc-button-active-border-color: #2563eb !important;
            --fc-today-bg-color: rgba(30, 58, 138, 0.4) !important;
            --fc-page-bg-color: #0f172a !important;
            --fc-neutral-bg-color: #1e293b !important;
        }

        html.dark .fc .fc-toolbar-title {
            color: #f8fafc !important;
        }

        html.dark .fc .fc-col-header-cell-cushion,
        html.dark .fc .fc-daygrid-day-number,
        html.dark .fc .fc-list-day-text,
        html.dark .fc .fc-list-day-side-text,
        html.dark .fc .fc-list-event-title,
        html.dark .fc .fc-list-event-time {
            color: #f8fafc !important;
        }

        html.dark .fc-toolbar-chunk:last-child .fc-button-group {
            background-color: #0f172a !important;
            border-color: #334155 !important;
        }

        html.dark .fc-toolbar-chunk:last-child .fc-button-group .fc-button {
            color: #cbd5e1 !important;
        }

        html.dark .fc-toolbar-chunk:last-child .fc-button-group .fc-button-active {
            background-color: #2563eb !important;
            color: #ffffff !important;
        }

        html.dark .fc-theme-standard td, 
        html.dark .fc-theme-standard th, 
        html.dark .fc-scrollgrid {
            border-color: #334155 !important;
        }
    </style>

    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20 shrink-0">
                    <i data-lucide="calendar" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Kalender & Agenda Wawancara</h1>
                        <span class="px-2.5 py-0.5 bg-blue-50 text-blue-700 border border-blue-200/80 text-[11px] font-bold rounded-full">
                            Pusat Jadwal
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola seluruh jadwal wawancara kerja, link meeting, dan ekspor pengingat kalender.</p>
                </div>
            </div>

            <button onclick="openModal('addInterviewModal')" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 flex items-center justify-center gap-2 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Jadwal Wawancara</span>
            </button>
        </div>

        <!-- FullCalendar & List Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- FullCalendar Container (2 Columns) -->
            <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-6">
                <div id="fullCalendarContainer"></div>
            </div>

            <!-- Upcoming List Column (1 Column) -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i data-lucide="clock" class="w-4 h-4 text-purple-600"></i>
                        <h2 class="font-extrabold text-slate-900 text-sm">Daftar Jadwal Mendatang</h2>
                    </div>
                </div>

                <div class="space-y-3">
                    @forelse($interviews as $inv)
                        <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-2xl space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-extrabold text-xs text-slate-900">{{ $inv->jobApplication->company->name ?? '-' }}</span>
                                <span class="px-2.5 py-0.5 bg-blue-50 text-blue-700 border border-blue-200/80 text-[10px] font-bold rounded-full">
                                    {{ $inv->interview_type }}
                                </span>
                            </div>
                            <p class="text-xs font-semibold text-slate-700">{{ $inv->title }}</p>
                            <p class="text-[11px] text-slate-500 flex items-center gap-1">
                                <i data-lucide="calendar" class="w-3 h-3 text-slate-400"></i>
                                <span>{{ $inv->interview_date ? $inv->interview_date->format('d M Y - H:i') : '' }} WIB</span>
                            </p>

                            <div class="pt-2 flex flex-wrap items-center gap-1.5 border-t border-slate-200/60">
                                @if($inv->meeting_link)
                                    <a href="{{ $inv->meeting_link }}" target="_blank" class="px-2.5 py-1 bg-blue-600 text-white font-bold rounded-lg text-[10px] flex items-center gap-1 shadow-2xs">
                                        <i data-lucide="video" class="w-3 h-3"></i>
                                        <span>Link Meeting</span>
                                    </a>
                                @endif
                                <a href="{{ $inv->google_calendar_url }}" target="_blank" class="px-2 py-1 bg-indigo-50 border border-indigo-200 text-indigo-700 font-extrabold rounded-lg text-[10px] flex items-center gap-1 hover:bg-indigo-100 transition-all">
                                    <i data-lucide="calendar-plus" class="w-3 h-3 text-indigo-600"></i>
                                    <span>Google Calendar</span>
                                </a>
                                <a href="{{ route('interviews.ics', $inv->id) }}" class="px-2 py-1 bg-white border border-slate-200 text-slate-700 font-bold rounded-lg text-[10px] flex items-center gap-1 hover:bg-slate-100 transition-all">
                                    <i data-lucide="download" class="w-3 h-3 text-slate-500"></i>
                                    <span>.ics</span>
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-6">Belum ada jadwal wawancara.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- ADD INTERVIEW MODAL -->
    <div id="addInterviewModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4 md:p-6">
        <div class="bg-white w-full max-w-md rounded-[32px] shadow-2xl border border-slate-200/80 p-6 md:p-8 space-y-6 max-h-[90vh] overflow-y-auto">
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="calendar" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base tracking-tight">Tambah Jadwal Wawancara</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Jadwalkan wawancara baru dan link meeting pendukung.</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('addInterviewModal')" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-all shrink-0"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>

            <!-- Modal Form -->
            <form action="{{ route('interviews.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="briefcase" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Pilih Lamaran Pekerjaan *</span>
                    </label>
                    <select name="job_application_id" required class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                        <option value="" disabled selected>-- Pilih Lamaran Pekerjaan --</option>
                        @foreach($applications as $appItem)
                            <option value="{{ $appItem->id }}">{{ $appItem->company->name ?? 'Company' }} - {{ $appItem->position }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="type" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Judul / Tahapan Wawancara *</span>
                    </label>
                    <input type="text" name="title" required placeholder="Misal: Wawancara HR & Asesmen Teknis" class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-blue-600"></i>
                            <span>Tanggal *</span>
                        </label>
                        <input type="hidden" name="interview_date" id="cal_inv_date" value="{{ date('Y-m-d') }}">
                        <button type="button" onclick="openHeroUIDatePicker('cal_inv_date')" class="w-full px-4 py-2.5 bg-slate-50/80 hover:bg-slate-100 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 flex items-center justify-between transition-all outline-none">
                            <span id="cal_inv_date_display">{{ date('d M Y') }}</span>
                            <i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i>
                        </button>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i data-lucide="clock" class="w-3.5 h-3.5 text-blue-600"></i>
                            <span>Waktu *</span>
                        </label>
                        <input type="hidden" name="interview_time" id="cal_inv_time" value="10:00">
                        <button type="button" onclick="openHeroUITimePicker('cal_inv_time')" class="w-full px-4 py-2.5 bg-slate-50/80 hover:bg-slate-100 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 flex items-center justify-between transition-all outline-none">
                            <span id="cal_inv_time_display">10:00 WIB</span>
                            <i data-lucide="clock" class="w-4 h-4 text-slate-400"></i>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="video" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Tipe Wawancara *</span>
                    </label>
                    <select name="interview_type" class="custom-select w-full bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                        <option value="Online / Virtual">Online / Virtual (Google Meet / Zoom)</option>
                        <option value="Tatap Muka / WFO">Tatap Muka / WFO (Kantor)</option>
                        <option value="Wawancara Telepon">Wawancara Telepon</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="link" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Link Meeting Virtual (Optional)</span>
                    </label>
                    <input type="url" name="meeting_link" placeholder="https://meet.google.com/xyz" class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeModal('addInterviewModal')" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-all">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('fullCalendarContainer');
            var eventsData = {!! json_encode($events ?? []) !!};

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'id',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek'
                },
                buttonText: {
                    today: 'Hari Ini',
                    month: 'Bulan',
                    week: 'Minggu'
                },
                events: eventsData
            });

            calendar.render();
        });
    </script>
</x-app-layout>
