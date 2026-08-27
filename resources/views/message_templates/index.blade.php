<x-app-layout>
    <x-slot name="title">Template Pesan HR - JobTrack</x-slot>

    <div class="space-y-6">
        <!-- Seragam Header Banner -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20 shrink-0">
                    <i data-lucide="message-square-text" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Template Pesan HR & Pewawancara</h1>
                        <span class="px-2.5 py-0.5 bg-slate-100 text-slate-700 border border-slate-200/80 text-[11px] font-bold rounded-full">
                            1-Click Copy
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Pesan profesional siap pakai untuk follow-up HR, konfirmasi wawancara, dan ucapan terima kasih.</p>
                </div>
            </div>
        </div>

        <!-- Auto-Fill Filter Bar -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-2xs space-y-3">
            <label class="block text-xs font-extrabold text-slate-800 uppercase tracking-wider">Pilih Lamaran Kerja (Untuk Auto-Fill Otomatis):</label>
            <form method="GET" action="{{ route('message-templates.index') }}" class="flex flex-col sm:flex-row items-center gap-3">
                <select name="application_id" onchange="this.form.submit()" class="custom-select w-full sm:w-80 px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-blue-600">
                    <option value="">-- Tanpa Auto-Fill (Gunakan Placeholder) --</option>
                    @foreach($applications as $app)
                        <option value="{{ $app->id }}" {{ request('application_id') == $app->id ? 'selected' : '' }}>
                            {{ $app->company->name ?? 'Perusahaan' }} - {{ $app->position }}
                        </option>
                    @endforeach
                </select>
                @if(request('application_id'))
                    <a href="{{ route('message-templates.index') }}" class="px-3 py-2 text-xs font-bold text-slate-500 hover:text-slate-800">Reset Filter</a>
                @endif
            </form>
        </div>

        <!-- Message Templates List Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($templates as $tpl)
                @php
                    $content = $tpl['content'];
                    if ($selectedApp) {
                        $content = str_replace(
                            ['{NAMA_PERUSAHAAN}', '{POSISI}', '{TANGGAL_MELAMAR}', '{NAMA_PELAMAR}', '{EMAIL_PELAMAR}', '{EKSPEKTASI_GAJI}'],
                            [
                                $selectedApp->company->name ?? 'Nama Perusahaan',
                                $selectedApp->position,
                                $selectedApp->applied_date ? $selectedApp->applied_date->format('d M Y') : 'beberapa waktu lalu',
                                Auth::user()->name,
                                Auth::user()->email,
                                $selectedApp->salary_range ?: 'Rp 10.000.000 - Rp 15.000.000'
                            ],
                            $content
                        );
                    } else {
                        $content = str_replace(
                            ['{NAMA_PELAMAR}', '{EMAIL_PELAMAR}'],
                            [Auth::user()->name, Auth::user()->email],
                            $content
                        );
                    }
                @endphp
                <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-2xs hover:shadow-md transition-all space-y-4 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-start justify-between">
                            <div class="space-y-0.5">
                                <span class="px-2.5 py-0.5 bg-blue-50 text-blue-700 border border-blue-200 text-[10px] font-bold rounded-full">
                                    {{ $tpl['category'] }} • {{ $tpl['language'] }}
                                </span>
                                <h3 class="font-extrabold text-sm text-slate-900 tracking-tight pt-1">{{ $tpl['title'] }}</h3>
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-500 font-medium">{{ $tpl['description'] }}</p>

                        <!-- Template Content Box -->
                        <div class="relative">
                            <textarea readonly id="tpl_text_{{ $tpl['id'] }}" class="w-full h-44 p-3.5 bg-slate-50 border border-slate-200/80 rounded-2xl text-xs font-mono text-slate-800 leading-relaxed resize-none focus:outline-none">{{ $content }}</textarea>
                        </div>
                    </div>

                    <!-- Action Copy Button -->
                    <div class="pt-2 flex items-center justify-between border-t border-slate-100">
                        <span class="text-[10px] text-slate-400 font-bold">Siap Kirim</span>
                        <button onclick="copyTemplateText('tpl_text_{{ $tpl['id'] }}', this)" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 flex items-center gap-1.5 transition-all hover:scale-[1.02] active:scale-[0.98]">
                            <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                            <span>Salin Pesan</span>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        function copyTemplateText(elementId, btn) {
            const textarea = document.getElementById(elementId);
            if (!textarea) return;

            textarea.select();
            textarea.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(textarea.value).then(() => {
                const originalHtml = btn.innerHTML;
                btn.innerHTML = '<i data-lucide="check" class="w-3.5 h-3.5 text-emerald-300"></i><span>Tersalin!</span>';
                btn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                btn.classList.add('bg-emerald-600');
                
                if (typeof lucide !== 'undefined') lucide.createIcons();

                setTimeout(() => {
                    btn.innerHTML = originalHtml;
                    btn.classList.remove('bg-emerald-600');
                    btn.classList.add('bg-blue-600', 'hover:bg-blue-700');
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                }, 2000);
            });
        }
    </script>
</x-app-layout>
