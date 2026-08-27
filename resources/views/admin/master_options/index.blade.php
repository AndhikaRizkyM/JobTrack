<x-app-layout>
    <x-slot name="title">Pengaturan Dropdown (Master Content) - Admin Portal</x-slot>

    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20 shrink-0">
                    <i data-lucide="sliders" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Data Master Dropdown</h1>
                        <span class="px-2.5 py-0.5 bg-blue-50 text-blue-700 border border-blue-200 text-[11px] font-bold rounded-full">
                            Kustomisasi
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola opsi dropdown, urutan tampilan, dan status aktif master data sistem.</p>
                </div>
            </div>

            <button onclick="openModal('addOptionModal')" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 flex items-center justify-center gap-2 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Tambah Opsi Baru</span>
            </button>
        </div>

        <!-- Category Selector Tabs with Fixed Counts -->
        <div class="flex items-center gap-2 overflow-x-auto pb-2 border-b border-slate-200">
            @foreach($categories as $catKey => $catLabel)
                @php
                    $count = $categoryCounts[$catKey] ?? 0;
                @endphp
                <a href="{{ route('admin.master-options.index', ['category' => $catKey]) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-2 {{ $category === $catKey ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                    <span>{{ strtoupper($catKey) }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] {{ $category === $catKey ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600 font-bold' }}">
                        {{ $count }}
                    </span>
                </a>
            @endforeach
        </div>

        <div class="bg-blue-50/60 p-4 rounded-2xl border border-blue-200/80 text-xs text-blue-900 flex items-center gap-2">
            <i data-lucide="info" class="w-4 h-4 text-blue-600 shrink-0"></i>
            <span>Mengelola kategori <strong>{{ strtoupper($category) }}</strong>: {{ $categories[$category] }}</span>
        </div>

        <!-- Master Options Table -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="p-4 w-32">Urutan (Sort)</th>
                            <th class="p-4">Nama Opsi Dropdown</th>
                            <th class="p-4">Status Aktif</th>
                            <th class="p-4">Tanggal Dibuat</th>
                            <th class="p-4 text-right">Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($options as $opt)
                            <tr class="hover:bg-slate-50/80 transition-all">
                                <td class="p-4">
                                    <div class="flex items-center gap-1.5 font-bold text-slate-900">
                                        <span class="w-6">#{{ $opt->sort_order }}</span>
                                        <div class="flex items-center gap-1">
                                            <form action="{{ route('admin.master-options.move', ['master_option' => $opt->id, 'direction' => 'up']) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="p-1 hover:bg-slate-200 rounded text-slate-600 font-bold" title="Pindah Naik">▲</button>
                                            </form>
                                            <form action="{{ route('admin.master-options.move', ['master_option' => $opt->id, 'direction' => 'down']) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="p-1 hover:bg-slate-200 rounded text-slate-600 font-bold" title="Pindah Turun">▼</button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 font-extrabold text-slate-900 text-sm">{{ $opt->name }}</td>
                                <td class="p-4">
                                    @if($opt->is_active)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="p-4 text-slate-400">{{ $opt->created_at->format('d M Y') }}</td>
                                <td class="p-4 text-right space-x-2">
                                    <button onclick="openEditOptionModal({{ $opt->id }}, '{{ addslashes($opt->name) }}', {{ $opt->sort_order }}, {{ $opt->is_active ? 'true' : 'false' }})" class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 font-extrabold rounded-xl text-xs inline-flex items-center gap-1.5 transition-all">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                        <span>Edit Opsi & Status</span>
                                    </button>
                                    <form action="{{ route('admin.master-options.destroy', $opt->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus opsi dropdown ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl text-xs font-bold transition-all">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-xs text-slate-400">Belum ada opsi untuk kategori ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ADD OPTION MODAL -->
    <div id="addOptionModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4 md:p-6">
        <div class="bg-white w-full max-w-md rounded-[32px] shadow-2xl border border-slate-200/80 p-6 md:p-8 space-y-6">
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="plus-circle" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base tracking-tight">Tambah Opsi Dropdown</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Tambah opsi pilihan baru untuk kategori master data.</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('addOptionModal')" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-all shrink-0"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>

            <!-- Modal Form -->
            <form action="{{ route('admin.master-options.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="category" value="{{ $category }}">
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="tag" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Kategori Dropdown</span>
                    </label>
                    <input type="text" value="{{ strtoupper($category) }}" disabled class="w-full px-4 py-2.5 bg-slate-100/90 border border-slate-200 rounded-2xl text-xs font-extrabold text-slate-600">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="edit-3" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Nama Pilihan (Content Dropdown) *</span>
                    </label>
                    <input type="text" name="name" required placeholder="Misal: Glassdoor / Screening Test" class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="hash" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Nomor Urutan Tampil (Sort Order) *</span>
                    </label>
                    <input type="number" name="sort_order" value="{{ count($options) + 1 }}" min="1" required class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeModal('addOptionModal')" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-all">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">Simpan Opsi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT OPTION MODAL -->
    <div id="editOptionModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4 md:p-6">
        <div class="bg-white w-full max-w-md rounded-[32px] shadow-2xl border border-slate-200/80 p-6 md:p-8 space-y-6">
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="edit-3" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base tracking-tight">Edit Nama & Status Opsi</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Perbarui nama pilihan, urutan, dan status aktif master option.</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('editOptionModal')" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-all shrink-0"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>

            <!-- Modal Form -->
            <form id="editOptionForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="type" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Nama Pilihan (Content Dropdown) *</span>
                    </label>
                    <input type="text" name="name" id="edit_opt_name" required class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="hash" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Nomor Urutan Tampil (Sort Order) *</span>
                    </label>
                    <input type="number" name="sort_order" id="edit_opt_sort" min="1" required class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div class="p-3.5 bg-slate-50/80 hover:bg-slate-100/60 border border-slate-200/90 rounded-2xl flex items-center gap-3 transition-all cursor-pointer">
                    <input type="checkbox" name="is_active" id="edit_opt_active" value="1" class="rounded-lg border-slate-300 text-blue-600 focus:ring-blue-500 w-4 h-4 cursor-pointer">
                    <div>
                        <label for="edit_opt_active" class="text-xs font-extrabold text-slate-900 block cursor-pointer">Tampilkan di Dropdown User (Status Aktif)</label>
                        <p class="text-[11px] text-slate-500 font-medium">Jika dicentang, opsi ini akan muncul di seluruh dropdown aplikasi.</p>
                    </div>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeModal('editOptionModal')" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-all">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditOptionModal(id, name, sortOrder, isActive) {
            document.getElementById('editOptionForm').action = `/admin/master-options/${id}`;
            document.getElementById('edit_opt_name').value = name;
            document.getElementById('edit_opt_sort').value = sortOrder;
            document.getElementById('edit_opt_active').checked = isActive;
            openModal('editOptionModal');
        }
    </script>
</x-app-layout>
