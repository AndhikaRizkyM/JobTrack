<x-app-layout>
    <x-slot name="title">Generator Cover Letter - JobTrack</x-slot>

    <div class="space-y-6">
        <!-- Seragam Header Banner -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20 shrink-0">
                    <i data-lucide="file-text" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Generator Surat Lamaran (Cover Letter)</h1>
                        <span class="px-2.5 py-0.5 bg-slate-100 text-slate-700 border border-slate-200/80 text-[11px] font-bold rounded-full">
                            Auto Draft
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Buat draf Surat Lamaran Kerja (*Cover Letter*) profesional secara cepat dengan pilihan tone Bahasa Indonesia atau Inggris.</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form Inputs Parameter (Left Column) -->
            <div class="lg:col-span-5 bg-white border border-slate-200/80 rounded-3xl p-6 shadow-2xs space-y-4">
                <h3 class="font-extrabold text-sm text-slate-900 tracking-tight pb-2 border-b border-slate-100">
                    Parameter Surat Lamaran
                </h3>

                <form id="coverLetterForm" onsubmit="generateCoverLetter(event)" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" name="applicant_name" value="{{ Auth::user()->name }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-semibold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Lamaran Terdaftar (Autofill)</label>
                        <select onchange="autofillFromApp(this)" class="custom-select w-full bg-slate-50 border border-slate-200 rounded-2xl text-xs font-semibold text-slate-900 focus:bg-white focus:border-blue-600 outline-none">
                            <option value="">-- Isi Manual atau Pilih Lamaran --</option>
                            @foreach($applications as $app)
                                <option value="{{ json_encode(['company' => $app->company->name ?? '', 'position' => $app->position, 'id' => $app->id]) }}">
                                    {{ $app->company->name ?? 'Perusahaan' }} - {{ $app->position }}
                                </option>
                            @endforeach
                        </select>
                        <input type="hidden" name="job_application_id" id="job_application_id" value="">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Perusahaan Target <span class="text-rose-500">*</span></label>
                            <input type="text" id="cl_company" name="company_name" required placeholder="PT Teknologi Mulia" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-semibold text-slate-900 focus:bg-white focus:border-blue-600 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Posisi Dilamar <span class="text-rose-500">*</span></label>
                            <input type="text" id="cl_position" name="position" required placeholder="Frontend Engineer" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-semibold text-slate-900 focus:bg-white focus:border-blue-600 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Lama Pengalaman <span class="text-rose-500">*</span></label>
                            <input type="text" name="years_experience" required placeholder="3 tahun" value="3 tahun" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-semibold text-slate-900 focus:bg-white focus:border-blue-600 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Gaya Bahasa (Tone) <span class="text-rose-500">*</span></label>
                            <select name="tone" class="custom-select w-full bg-slate-50 border border-slate-200 rounded-2xl text-xs font-semibold text-slate-900 focus:bg-white focus:border-blue-600 outline-none">
                                <option value="modern">Modern & Dinamis</option>
                                <option value="formal">Formal & Konservatif</option>
                                <option value="english">Professional English</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">3 Keahlian Utama <span class="text-rose-500">*</span></label>
                        <input type="text" name="key_skills" required placeholder="Laravel, Vue.js, & Tailwind CSS" value="Laravel, Vue.js, & Tailwind CSS" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-semibold text-slate-900 focus:bg-white focus:border-blue-600 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Motivasi / Alasan Utama (Optional)</label>
                        <textarea name="motivation" rows="2" placeholder="Sebutkan inovasi atau reputasi perusahaan yang menarik perhatian Anda..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-medium text-slate-900 focus:bg-white focus:border-blue-600 outline-none resize-none"></textarea>
                    </div>

                    <button type="submit" id="btnGenerateCL" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-2xl text-xs shadow-md shadow-blue-500/20 flex items-center justify-center gap-2 transition-all hover:scale-[1.01] active:scale-[0.99]">
                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                        <span>Generate Draft Cover Letter</span>
                    </button>
                </form>
            </div>

            <!-- Live Preview Result Box (Right Column) -->
            <div class="lg:col-span-7 bg-white border border-slate-200/80 rounded-3xl p-6 shadow-2xs space-y-4 flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <h3 class="font-extrabold text-sm text-slate-900 tracking-tight flex items-center gap-2">
                            <i data-lucide="eye" class="w-4 h-4 text-blue-600"></i>
                            <span>Pratinjau Hasil Surat Lamaran</span>
                        </h3>
                        <span id="previewStatusBadge" class="px-2.5 py-0.5 bg-slate-100 text-slate-500 text-[10px] font-bold rounded-full">
                            Draft Siap
                        </span>
                    </div>

                    <textarea id="coverLetterResult" readonly rows="16" class="w-full p-4 bg-slate-50 border border-slate-200/80 rounded-2xl text-xs font-sans text-slate-900 leading-relaxed resize-none focus:outline-none">Klik tombol "Generate Draft Cover Letter" untuk membuat draf surat lamaran profesional secara otomatis...</textarea>
                </div>

                <!-- Quick Action Buttons -->
                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-end gap-2">
                    <button type="button" onclick="copyCoverLetterText()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs flex items-center gap-1.5 transition-all">
                        <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                        <span>Salin Teks</span>
                    </button>
                    <button type="button" onclick="downloadCoverLetterTxt()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs flex items-center gap-1.5 transition-all">
                        <i data-lucide="download" class="w-3.5 h-3.5"></i>
                        <span>Unduh .TXT</span>
                    </button>
                    <button type="button" onclick="saveCoverLetterToAttachments()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 flex items-center gap-1.5 transition-all">
                        <i data-lucide="folder-plus" class="w-3.5 h-3.5"></i>
                        <span>Simpan ke Dokumen</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function autofillFromApp(select) {
            if (!select.value) return;
            try {
                const data = JSON.parse(select.value);
                document.getElementById('cl_company').value = data.company;
                document.getElementById('cl_position').value = data.position;
                document.getElementById('job_application_id').value = data.id || '';
            } catch(e) {}
        }

        function generateCoverLetter(e) {
            e.preventDefault();
            const form = document.getElementById('coverLetterForm');
            const formData = new FormData(form);
            const btn = document.getElementById('btnGenerateCL');

            btn.disabled = true;
            btn.innerText = 'Memproses Generator...';

            fetch('{{ route("cover-letter-builder.generate") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = '<i data-lucide="sparkles" class="w-4 h-4"></i><span>Generate Draft Cover Letter</span>';
                if (data.success) {
                    document.getElementById('coverLetterResult').value = data.letter;
                    document.getElementById('previewStatusBadge').className = 'px-2.5 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold rounded-full';
                    document.getElementById('previewStatusBadge').innerText = 'Selesai Digenerate';
                }
                if (typeof lucide !== 'undefined') lucide.createIcons();
            })
            .catch(() => {
                btn.disabled = false;
                btn.innerHTML = '<i data-lucide="sparkles" class="w-4 h-4"></i><span>Generate Draft Cover Letter</span>';
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        }

        function copyCoverLetterText() {
            const textarea = document.getElementById('coverLetterResult');
            textarea.select();
            navigator.clipboard.writeText(textarea.value).then(() => {
                alert('Surat lamaran berhasil disalin ke clipboard!');
            });
        }

        function downloadCoverLetterTxt() {
            const text = document.getElementById('coverLetterResult').value;
            const element = document.createElement('a');
            const file = new Blob([text], {type: 'text/plain'});
            element.href = URL.createObjectURL(file);
            element.download = 'Surat_Lamaran_JobTrack.txt';
            document.body.appendChild(element);
            element.click();
            document.body.removeChild(element);
        }

        function saveCoverLetterToAttachments() {
            const content = document.getElementById('coverLetterResult').value;
            const company = document.getElementById('cl_company').value || 'Umum';
            const appId = document.getElementById('job_application_id').value;

            if (!content || content.startsWith('Klik tombol')) {
                alert('Silakan generate draf surat terlebih dahulu!');
                return;
            }

            fetch('{{ route("cover-letter-builder.save") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    title: 'Cover Letter - ' + company,
                    content: content,
                    job_application_id: appId
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                }
            });
        }
    </script>
</x-app-layout>
