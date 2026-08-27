<x-app-layout>
    <x-slot name="title">Kelola Perusahaan - Admin Portal</x-slot>

    <div class="space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Kelola Seluruh Perusahaan</h1>
                <p class="text-xs text-slate-500 mt-1">Admin dapat menyunting atau menghapus data perusahaan di seluruh sistem.</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="p-4">Nama Perusahaan</th>
                            <th class="p-4">Pemilik (User)</th>
                            <th class="p-4">Industri</th>
                            <th class="p-4">Total Lamaran</th>
                            <th class="p-4">Website</th>
                            <th class="p-4 text-right">Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($companies as $cmp)
                            <tr class="hover:bg-slate-50/80 transition-all">
                                <td class="p-4 font-bold text-slate-900">{{ $cmp->name }}</td>
                                <td class="p-4 text-slate-700 font-semibold">{{ $cmp->user->name }}</td>
                                <td class="p-4">{{ $cmp->industry ?? '-' }}</td>
                                <td class="p-4 font-semibold text-slate-800">{{ $cmp->job_applications_count }} Lamaran</td>
                                <td class="p-4 text-blue-600">{{ $cmp->website ?? '-' }}</td>
                                <td class="p-4 text-right space-x-2">
                                    <form action="{{ route('admin.companies.destroy', $cmp->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus perusahaan ini?')">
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
                {{ $companies->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
