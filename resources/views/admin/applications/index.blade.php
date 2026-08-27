<x-app-layout>
    <x-slot name="title">Kelola Semua Lamaran - Admin Portal</x-slot>

    <div class="space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Kelola Seluruh Lamaran Pekerjaan</h1>
                <p class="text-xs text-slate-500 mt-1">Admin dapat melihat, mengubah status, pemilik, atau menghapus lamaran milik pengguna mana pun.</p>
            </div>
        </div>

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('admin.applications.index') }}" class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-48">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari posisi, perusahaan, atau nama user..." class="w-full rounded-xl border-slate-200 text-xs focus:ring-blue-500">
            </div>
            <div class="w-44">
                <select name="status" class="w-full rounded-xl border-slate-200 text-xs focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-slate-900 text-white rounded-xl text-xs font-semibold hover:bg-slate-800">Filter</button>
        </form>

        <!-- Applications Master Table -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="p-4">Pemilik (User)</th>
                            <th class="p-4">Perusahaan</th>
                            <th class="p-4">Posisi</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Prioritas</th>
                            <th class="p-4">Tgl Melamar</th>
                            <th class="p-4 text-right">Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($applications as $app)
                            <tr class="hover:bg-slate-50/80 transition-all">
                                <td class="p-4 font-bold text-slate-900">{{ $app->user->name }}</td>
                                <td class="p-4 text-slate-800 font-semibold">{{ $app->company->name }}</td>
                                <td class="p-4 font-medium text-slate-800">{{ $app->position }}</td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        {{ $app->status }}
                                    </span>
                                </td>
                                <td class="p-4 font-semibold">{{ $app->priority }}</td>
                                <td class="p-4 text-slate-400">{{ $app->applied_date->format('d M Y') }}</td>
                                <td class="p-4 text-right space-x-2">
                                    <button onclick="openEditModal({{ $app->id }}, '{{ $app->user_id }}', '{{ $app->company_id }}', '{{ addslashes($app->position) }}', '{{ addslashes($app->source) }}', '{{ $app->status }}', '{{ $app->priority }}', '{{ $app->applied_date->format('Y-m-d') }}')" class="px-3 py-1 bg-blue-50 text-blue-600 hover:bg-blue-100 font-bold rounded-lg text-xs">
                                        Edit Full
                                    </button>
                                    <form action="{{ route('admin.applications.destroy', $app->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus lamaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-xs font-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4">
                {{ $applications->links() }}
            </div>
        </div>
    </div>

    <!-- EDIT APPLICATION MODAL -->
    <div id="adminEditAppModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-900 text-sm">Edit Data Lamaran (Admin)</h3>
                <button type="button" onclick="closeModal('adminEditAppModal')" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-all shrink-0"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>
            <form id="adminEditAppForm" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pemilik (User) *</label>
                    <select name="user_id" id="edit_user_id" class="w-full rounded-xl border-slate-200 text-xs">
                        @foreach($users as $usr)
                            <option value="{{ $usr->id }}">{{ $usr->name }} ({{ $usr->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Perusahaan *</label>
                    <select name="company_id" id="edit_company_id" class="w-full rounded-xl border-slate-200 text-xs">
                        @foreach($companies as $cmp)
                            <option value="{{ $cmp->id }}">{{ $cmp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Posisi *</label>
                    <input type="text" name="position" id="edit_position" required class="w-full rounded-xl border-slate-200 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status *</label>
                        <select name="status" id="edit_status" class="w-full rounded-xl border-slate-200 text-xs">
                            @foreach($statuses as $st)
                                <option value="{{ $st }}">{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Prioritas *</label>
                        <select name="priority" id="edit_priority" class="w-full rounded-xl border-slate-200 text-xs">
                            <option value="High">High</option>
                            <option value="Medium">Medium</option>
                            <option value="Low">Low</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Sumber *</label>
                        <input type="text" name="source" id="edit_source" required class="w-full rounded-xl border-slate-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tgl Melamar *</label>
                        <input type="date" name="applied_date" id="edit_applied_date" required class="w-full rounded-xl border-slate-200 text-xs">
                    </div>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeModal('adminEditAppModal')" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 text-white font-semibold text-xs shadow-md">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, userId, companyId, position, source, status, priority, appliedDate) {
            document.getElementById('adminEditAppForm').action = `/admin/applications/${id}`;
            document.getElementById('edit_user_id').value = userId;
            document.getElementById('edit_company_id').value = companyId;
            document.getElementById('edit_position').value = position;
            document.getElementById('edit_source').value = source;
            document.getElementById('edit_status').value = status;
            document.getElementById('edit_priority').value = priority;
            document.getElementById('edit_applied_date').value = appliedDate;

            openModal('adminEditAppModal');
        }
    </script>
</x-app-layout>
