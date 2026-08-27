<x-app-layout>
    <x-slot name="title">Daftar Perusahaan - JobTrack</x-slot>

    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20 shrink-0">
                    <i data-lucide="building-2" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Daftar Perusahaan</h1>
                        <span class="px-2.5 py-0.5 bg-slate-100 text-slate-700 border border-slate-200/80 text-[11px] font-bold rounded-full">
                            {{ count($companies) }} Terdaftar
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Direktori profil perusahaan target dan histori lamaran yang Anda ajukan.</p>
                </div>
            </div>

            <button onclick="openModal('addCompanyModal')" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 flex items-center justify-center gap-2 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Perusahaan Baru</span>
            </button>
        </div>

        <!-- Companies Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($companies as $cmp)
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-5 space-y-4 hover:shadow-md transition-all">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-blue-600 text-white flex items-center justify-center font-extrabold text-sm shadow-2xs">
                                {{ strtoupper(substr($cmp->name, 0, 2)) }}
                            </div>
                            <div>
                                <h3 class="font-extrabold text-slate-900 text-sm tracking-tight">{{ $cmp->name }}</h3>
                                <p class="text-[11px] text-slate-500 font-medium">{{ $cmp->industry ?? 'Teknologi' }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-0.5 bg-slate-100 text-slate-700 border border-slate-200/80 text-[11px] font-bold rounded-full">
                            {{ $cmp->job_applications_count ?? 0 }} Lamaran
                        </span>
                    </div>

                    @if($cmp->location || $cmp->website)
                        <div class="space-y-1 text-xs text-slate-600 pt-1">
                            @if($cmp->location)
                                <p class="flex items-center gap-1.5 text-[11px] text-slate-500">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400"></i>
                                    <span>{{ $cmp->location }}</span>
                                </p>
                            @endif
                            @if($cmp->website)
                                <a href="{{ $cmp->website }}" target="_blank" class="flex items-center gap-1.5 text-[11px] text-blue-600 font-bold hover:underline">
                                    <i data-lucide="globe" class="w-3.5 h-3.5"></i>
                                    <span>Kunjungi Situs Web</span>
                                </a>
                            @endif
                        </div>
                    @endif

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        <a href="{{ route('companies.show', $cmp->id) }}" class="text-xs font-extrabold text-blue-600 hover:text-blue-700 flex items-center gap-1">
                            <span>Detail Profil</span>
                            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                        </a>
                        <form action="{{ route('companies.destroy', $cmp->id) }}" method="POST" onsubmit="return confirm('Hapus perusahaan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-xl transition-all" title="Hapus">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-8 rounded-3xl border border-slate-200/80 text-center text-xs text-slate-400">
                    Belum ada data perusahaan terdaftar. Silakan tambahkan perusahaan baru!
                </div>
            @endforelse
        </div>
    </div>

    <!-- ADD COMPANY MODAL -->
    <div id="addCompanyModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4 md:p-6">
        <div class="bg-white w-full max-w-md rounded-[32px] shadow-2xl border border-slate-200/80 p-6 md:p-8 space-y-6">
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="building-2" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base tracking-tight">Tambah Perusahaan Baru</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Daftarkan profil perusahaan target lamaran kerja Anda.</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('addCompanyModal')" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-all shrink-0"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>

            <!-- Modal Form -->
            <form action="{{ route('companies.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="building" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Nama Perusahaan *</span>
                    </label>
                    <input type="text" name="name" required placeholder="Misal: PT Teknologi Maju" class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="briefcase" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Industri / Sektor</span>
                    </label>
                    <input type="text" name="industry" placeholder="Misal: FinTech / Software House" class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Lokasi Kantor</span>
                    </label>
                    <input type="text" name="location" placeholder="Misal: Jakarta Selatan" class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="globe" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Situs Web Perusahaan</span>
                    </label>
                    <input type="url" name="website" placeholder="https://company.com" class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeModal('addCompanyModal')" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-all">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">Simpan Perusahaan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
