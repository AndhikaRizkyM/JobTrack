<x-app-layout>
    <x-slot name="title">Manajemen Pengguna - Admin Portal</x-slot>

    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20 shrink-0">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Manajemen Pengguna</h1>
                        <span class="px-2.5 py-0.5 bg-blue-50 text-blue-700 border border-blue-200 text-[11px] font-bold rounded-full">
                            Admin System
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola data pengguna, perbarui profil/role, dan proteksi akun Admin Utama sistem.</p>
                </div>
            </div>

            <button onclick="openModal('addUserModal')" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-xs shadow-md shadow-blue-500/20 flex items-center justify-center gap-2 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Tambah Pengguna Baru</span>
            </button>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="p-4">Pengguna</th>
                            <th class="p-4">Email</th>
                            <th class="p-4">Role Akses</th>
                            <th class="p-4">Total Lamaran</th>
                            <th class="p-4">Tanggal Daftar</th>
                            <th class="p-4 text-right">Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($users as $usr)
                            @php
                                $isPrimaryAdmin = ($usr->id === 1 || $usr->email === 'admin@jobtrack.com');
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-all">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center font-extrabold text-xs shadow-2xs">
                                            {{ strtoupper(substr($usr->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="font-extrabold text-slate-900 text-xs flex items-center gap-1.5">
                                                <span>{{ $usr->name }}</span>
                                                @if($isPrimaryAdmin)
                                                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-amber-500" title="Admin Utama"></i>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 font-semibold text-slate-600">{{ $usr->email }}</td>
                                <td class="p-4">
                                    @if($isPrimaryAdmin)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800 border border-amber-300 inline-flex items-center gap-1">
                                            <i data-lucide="shield-check" class="w-3 h-3 text-amber-600"></i>
                                            <span>Admin Utama</span>
                                        </span>
                                    @elseif($usr->is_admin)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">Administrator</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">Pengguna Reguler</span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-0.5 bg-slate-100 text-slate-700 border border-slate-200/80 text-[11px] font-bold rounded-full">
                                        {{ $usr->job_applications_count ?? 0 }} Lamaran
                                    </span>
                                </td>
                                <td class="p-4 text-slate-400">{{ $usr->created_at->format('d M Y') }}</td>
                                <td class="p-4 text-right space-x-1.5">
                                    @if($isPrimaryAdmin)
                                        <span class="px-3 py-1.5 bg-slate-100 text-slate-400 font-bold rounded-xl text-xs inline-flex items-center gap-1.5 cursor-not-allowed" title="Pengguna Admin Utama tidak dapat diedit atau dihapus">
                                            <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                                            <span>Terkunci (Utama)</span>
                                        </span>
                                    @else
                                        <!-- Edit User Data Button -->
                                        <button onclick="openEditUserModal({{ $usr->id }}, '{{ addslashes($usr->name) }}', '{{ addslashes($usr->email) }}', {{ $usr->is_admin ? 'true' : 'false' }})" class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 font-extrabold rounded-xl text-xs inline-flex items-center gap-1.5 transition-all">
                                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                            <span>Edit Data</span>
                                        </button>

                                        <!-- Toggle Role Button -->
                                        <form action="{{ route('admin.users.toggle-admin', $usr->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-all">
                                                {{ $usr->is_admin ? 'Jadikan Reguler' : 'Jadikan Admin' }}
                                            </button>
                                        </form>

                                        <!-- Delete User Button -->
                                        @if($usr->id !== Auth::id())
                                            <form action="{{ route('admin.users.destroy', $usr->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun pengguna {{ addslashes($usr->name) }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl text-xs font-bold transition-all">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-xs text-slate-400">Belum ada pengguna terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- ADD USER MODAL -->
    <div id="addUserModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4 md:p-6">
        <div class="bg-white w-full max-w-md rounded-[32px] shadow-2xl border border-slate-200/80 p-6 md:p-8 space-y-6">
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="user-plus" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base tracking-tight">Tambah Pengguna Baru</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Daftarkan akun pengguna baru ke dalam sistem.</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('addUserModal')" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-all shrink-0"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>

            <!-- Modal Form -->
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="user" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Nama Lengkap *</span>
                    </label>
                    <input type="text" name="name" required placeholder="Nama Pengguna" class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="mail" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Alamat Email *</span>
                    </label>
                    <input type="email" name="email" required placeholder="user@email.com" class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="key" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Kata Sandi (Minimal 8 karakter) *</span>
                    </label>
                    <input type="password" name="password" required minlength="8" placeholder="••••••••" class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div class="p-3.5 bg-slate-50/80 hover:bg-slate-100/60 border border-slate-200/90 rounded-2xl flex items-center gap-3 transition-all cursor-pointer">
                    <input type="checkbox" name="is_admin" id="add_is_admin" value="1" class="rounded-lg border-slate-300 text-blue-600 focus:ring-blue-500 w-4 h-4 cursor-pointer">
                    <div>
                        <label for="add_is_admin" class="text-xs font-extrabold text-slate-900 block cursor-pointer">Hak Akses Administrator</label>
                        <p class="text-[11px] text-slate-500 font-medium">Pengguna dengan hak akses admin dapat mengelola master data.</p>
                    </div>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeModal('addUserModal')" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-all">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT USER MODAL -->
    <div id="editUserModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden items-center justify-center p-4 md:p-6">
        <div class="bg-white w-full max-w-md rounded-[32px] shadow-2xl border border-slate-200/80 p-6 md:p-8 space-y-6">
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="edit-3" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base tracking-tight">Edit Data Pengguna</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Perbarui profil, alamat email, atau role pengguna.</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('editUserModal')" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-all shrink-0"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>

            <!-- Modal Form -->
            <form id="editUserForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="user" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Nama Lengkap *</span>
                    </label>
                    <input type="text" name="name" id="edit_user_name" required class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="mail" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Alamat Email *</span>
                    </label>
                    <input type="email" name="email" id="edit_user_email" required class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="key" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Ubah Kata Sandi (Kosongkan jika tidak diganti)</span>
                    </label>
                    <input type="password" name="password" minlength="8" placeholder="••••••••" class="w-full px-4 py-2.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                </div>
                <div class="p-3.5 bg-slate-50/80 hover:bg-slate-100/60 border border-slate-200/90 rounded-2xl flex items-center gap-3 transition-all cursor-pointer">
                    <input type="checkbox" name="is_admin" id="edit_user_is_admin" value="1" class="rounded-lg border-slate-300 text-blue-600 focus:ring-blue-500 w-4 h-4 cursor-pointer">
                    <div>
                        <label for="edit_user_is_admin" class="text-xs font-extrabold text-slate-900 block cursor-pointer">Hak Akses Administrator</label>
                        <p class="text-[11px] text-slate-500 font-medium">Jika dicentang, pengguna memiliki hak akses Admin.</p>
                    </div>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeModal('editUserModal')" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-all">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditUserModal(id, name, email, isAdmin) {
            document.getElementById('editUserForm').action = `/admin/users/${id}`;
            document.getElementById('edit_user_name').value = name;
            document.getElementById('edit_user_email').value = email;
            document.getElementById('edit_user_is_admin').checked = isAdmin;
            openModal('editUserModal');
        }
    </script>
</x-app-layout>
