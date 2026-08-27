<x-app-layout>
    <x-slot name="title">Matriks Perbandingan Penawaran Kerja - JobTrack</x-slot>

    <div class="space-y-6">
        <!-- Seragam Header Banner -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20 shrink-0">
                    <i data-lucide="scale" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Perbandingan Penawaran Kerja</h1>
                        <span class="px-2.5 py-0.5 bg-slate-100 text-slate-700 border border-slate-200/80 text-[11px] font-bold rounded-full">
                            {{ count($offers) }} Offer Tersimpan
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Bandingkan gaji kotor, estimasi THP bersih, sistem kerja, dan benefit kesehatan secara berdampingan.</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button onclick="openModal('addOfferModal')" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 flex items-center justify-center gap-2 transition-all hover:scale-[1.02] active:scale-[0.98]">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>Penawaran Baru</span>
                </button>
            </div>
        </div>

        <!-- Side-by-Side Comparison Matrix Card -->
        @if($offers->isEmpty())
            <!-- Empty State Card -->
            <div class="bg-white border border-slate-200/80 rounded-3xl p-12 text-center space-y-4 shadow-2xs">
                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center mx-auto border border-blue-100">
                    <i data-lucide="scale" class="w-8 h-8"></i>
                </div>
                <div class="space-y-1 max-w-md mx-auto">
                    <h3 class="text-base font-extrabold text-slate-900">Belum Ada Penawaran Kerja yang Dibandingkan</h3>
                    <p class="text-xs text-slate-500 font-medium">
                        Masukkan rincian gaji dan benefit dari surat penawaran (*Job Offer*) yang Anda terima untuk melihat matriks perbandingan presisi.
                    </p>
                </div>
                <button onclick="openModal('addOfferModal')" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 inline-flex items-center gap-2 transition-all">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>Tambah Offer Pertama</span>
                </button>
            </div>
        @else
            <!-- Comparison Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($offers as $offer)
                    @php
                        $gross = $offer->base_salary + $offer->allowances;
                        // Calculation estimates
                        $bpjs = round($gross * 0.03);
                        $pph = $gross > 4500000 ? round(($gross - 4500000) * 0.05) : 0;
                        $netTHP = max(0, $gross - $bpjs - $pph);
                    @endphp
                    <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-2xs hover:shadow-md transition-all space-y-5 relative flex flex-col justify-between">
                        <div class="space-y-4">
                            <!-- Offer Header & Status Badge -->
                            <div class="flex items-start justify-between pb-3 border-b border-slate-100">
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-blue-600 block mb-0.5">Penawaran Kerja</span>
                                    <h3 class="font-extrabold text-base text-slate-900 tracking-tight">{{ $offer->company_name }}</h3>
                                    <p class="text-xs text-slate-500 font-semibold">{{ $offer->position }}</p>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $offer->status === 'Accepted' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($offer->status === 'Declined' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                                    {{ $offer->status }}
                                </span>
                            </div>

                            <!-- Rating Score Indicator -->
                            <div class="p-3 bg-blue-50/60 border border-blue-100 rounded-2xl flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-700">Skor Kelayakan Benefit</span>
                                <span class="text-sm font-extrabold text-blue-600">{{ $offer->rating_score }} / 100</span>
                            </div>

                            <!-- Salary Details (Pill Sejajar Tanpa Border & Tanpa Titik Dua) -->
                            <div class="space-y-2 text-xs">
                                <div class="flex justify-between items-center py-2 px-3 bg-slate-50 rounded-xl">
                                    <span class="text-slate-600 font-semibold">Gaji Pokok</span>
                                    <span class="font-extrabold text-slate-900">Rp {{ number_format($offer->base_salary, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center py-2 px-3 bg-slate-50 rounded-xl">
                                    <span class="text-slate-600 font-semibold">Tunjangan</span>
                                    <span class="font-bold text-slate-700">Rp {{ number_format($offer->allowances, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center py-2 px-3 bg-blue-50 rounded-xl">
                                    <span class="font-extrabold text-blue-950">Total Gaji Kotor (Gross)</span>
                                    <span class="font-extrabold text-blue-600">Rp {{ number_format($gross, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center py-2 px-3 bg-emerald-50 rounded-xl">
                                    <span class="font-extrabold text-emerald-950">Estimasi THP Bersih</span>
                                    <span class="font-extrabold text-emerald-700">Rp {{ number_format($netTHP, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Work Model & Benefits (Sejajar Tanpa Border) -->
                            <div class="space-y-2 text-xs">
                                <div class="flex items-center justify-between py-2 px-3 bg-slate-50 rounded-xl">
                                    <span class="text-slate-600 font-semibold flex items-center gap-1.5">
                                        <i data-lucide="laptop" class="w-3.5 h-3.5 text-blue-600"></i>
                                        <span>Sistem Kerja</span>
                                    </span>
                                    <span class="font-bold text-slate-800">{{ $offer->work_system }}</span>
                                </div>
                                @if($offer->location)
                                    <div class="flex items-center justify-between py-2 px-3 bg-slate-50 rounded-xl">
                                        <span class="text-slate-600 font-semibold flex items-center gap-1.5">
                                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400"></i>
                                            <span>Lokasi</span>
                                        </span>
                                        <span class="font-bold text-slate-800">{{ $offer->location }}</span>
                                    </div>
                                @endif
                                @if($offer->health_benefit)
                                    <div class="flex items-center justify-between py-2 px-3 bg-slate-50 rounded-xl">
                                        <span class="text-slate-600 font-semibold flex items-center gap-1.5">
                                            <i data-lucide="heart-pulse" class="w-3.5 h-3.5 text-rose-500"></i>
                                            <span>Asuransi</span>
                                        </span>
                                        <span class="font-bold text-slate-800">{{ $offer->health_benefit }}</span>
                                    </div>
                                @endif
                                @if($offer->other_benefits)
                                    <div class="p-3 bg-slate-50 rounded-xl space-y-1">
                                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Benefit Tambahan</span>
                                        <p class="text-slate-700 leading-relaxed font-medium">{{ $offer->other_benefits }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Card Action Footer -->
                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                            <button onclick="editOffer({{ json_encode($offer) }})" class="px-3 py-1.5 text-blue-600 hover:bg-blue-50 rounded-xl text-xs font-bold transition-all flex items-center gap-1">
                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                <span>Edit Penawaran</span>
                            </button>
                            <form action="{{ route('offers.destroy', $offer->id) }}" method="POST" onsubmit="return confirm('Hapus penawaran kerja ini dari matriks?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 text-rose-600 hover:bg-rose-50 rounded-xl text-xs font-bold transition-all">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- ADD OFFER MODAL -->
    <div id="addOfferModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4 md:p-6">
        <div class="bg-white w-full max-w-xl rounded-[32px] shadow-2xl border border-slate-200/80 p-6 md:p-8 space-y-6 max-h-[90vh] overflow-y-auto">
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="scale" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base tracking-tight">Tambah Penawaran Kerja Baru</h3>
                        <p class="text-xs text-slate-500">Masukkan rincian kompensasi & benefit penawaran kerja.</p>
                    </div>
                </div>
                <button onclick="closeModal('addOfferModal')" class="p-2 text-slate-400 hover:text-slate-600 rounded-xl hover:bg-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('offers.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Nama Perusahaan <span class="text-rose-500">*</span></label>
                        <input type="text" name="company_name" required placeholder="Contoh: PT Teknologi Indonesia" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Posisi Pekerjaan <span class="text-rose-500">*</span></label>
                        <input type="text" name="position" required placeholder="Contoh: Senior Software Engineer" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Gaji Pokok Per Bulan (Rp) <span class="text-rose-500">*</span></label>
                        <input type="number" name="base_salary" required placeholder="12000000" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Tunjangan Tambahan (Rp)</label>
                        <input type="number" name="allowances" placeholder="2000000" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Sistem Kerja <span class="text-rose-500">*</span></label>
                        <select name="work_system" class="w-full custom-select px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                            <option value="Hybrid">Hybrid</option>
                            <option value="WFH">WFH (Remote)</option>
                            <option value="WFO">WFO (Onsite)</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Status Penawaran <span class="text-rose-500">*</span></label>
                        <select name="status" class="w-full custom-select px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                            <option value="Pending">Pending (Dipertimbangkan)</option>
                            <option value="Accepted">Accepted (Diterima)</option>
                            <option value="Declined">Declined (Ditolak)</option>
                        </select>
                    </div>

                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-xs font-bold text-slate-700">Skor Kelayakan Penawaran (1-100)</label>
                        <input type="number" name="rating_score" value="85" min="1" max="100" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-700">Asuransi / Benefit Kesehatan</label>
                    <input type="text" name="health_benefit" placeholder="Contoh: BPJS + Asuransi Swasta Prudential Pasien Rawat Inap" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-700">Benefit Tambahan Lainnya</label>
                    <textarea name="other_benefits" rows="2" placeholder="Fasilitas MacBook Pro M3, Tunjangan Internet, Bonus Tahunan 2x Gaji..." class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" onclick="closeModal('addOfferModal')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-all">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">Simpan Penawaran</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT OFFER MODAL -->
    <div id="editOfferModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4 md:p-6">
        <div class="bg-white w-full max-w-xl rounded-[32px] shadow-2xl border border-slate-200/80 p-6 md:p-8 space-y-6 max-h-[90vh] overflow-y-auto">
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="edit-3" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base tracking-tight">Edit Penawaran</h3>
                        <p class="text-xs text-slate-500">Ubah rincian penawaran, benefit, atau status penawaran.</p>
                    </div>
                </div>
                <button onclick="closeModal('editOfferModal')" class="p-2 text-slate-400 hover:text-slate-600 rounded-xl hover:bg-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form id="editOfferForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Nama Perusahaan <span class="text-rose-500">*</span></label>
                        <input type="text" id="edit_offer_company" name="company_name" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Posisi Pekerjaan <span class="text-rose-500">*</span></label>
                        <input type="text" id="edit_offer_position" name="position" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Gaji Pokok Per Bulan (Rp) <span class="text-rose-500">*</span></label>
                        <input type="number" id="edit_offer_base_salary" name="base_salary" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Tunjangan Tambahan (Rp)</label>
                        <input type="number" id="edit_offer_allowances" name="allowances" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Sistem Kerja <span class="text-rose-500">*</span></label>
                        <select id="edit_offer_work_system" name="work_system" class="w-full custom-select px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                            <option value="Hybrid">Hybrid</option>
                            <option value="WFH">WFH (Remote)</option>
                            <option value="WFO">WFO (Onsite)</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700">Status Penawaran <span class="text-rose-500">*</span></label>
                        <select id="edit_offer_status" name="status" class="w-full custom-select px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                            <option value="Pending">Pending (Dipertimbangkan)</option>
                            <option value="Accepted">Accepted (Diterima)</option>
                            <option value="Declined">Declined (Ditolak)</option>
                        </select>
                    </div>

                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-xs font-bold text-slate-700">Skor Kelayakan Penawaran (1-100)</label>
                        <input type="number" id="edit_offer_rating_score" name="rating_score" min="1" max="100" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-700">Asuransi / Benefit Kesehatan</label>
                    <input type="text" id="edit_offer_health_benefit" name="health_benefit" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-700">Benefit Tambahan Lainnya</label>
                    <textarea id="edit_offer_other_benefits" name="other_benefits" rows="2" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" onclick="closeModal('editOfferModal')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-all">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editOffer(offer) {
            document.getElementById('editOfferForm').action = '/offers/' + offer.id;
            document.getElementById('edit_offer_company').value = offer.company_name || '';
            document.getElementById('edit_offer_position').value = offer.position || '';
            document.getElementById('edit_offer_base_salary').value = offer.base_salary || 0;
            document.getElementById('edit_offer_allowances').value = offer.allowances || 0;
            document.getElementById('edit_offer_work_system').value = offer.work_system || 'WFO';
            document.getElementById('edit_offer_status').value = offer.status || 'Pending';
            document.getElementById('edit_offer_rating_score').value = offer.rating_score || 80;
            document.getElementById('edit_offer_health_benefit').value = offer.health_benefit || '';
            document.getElementById('edit_offer_other_benefits').value = offer.other_benefits || '';
            openModal('editOfferModal');
        }
    </script>
</x-app-layout>
