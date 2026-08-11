@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{ openAdd: false }">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white font-heading">Kelola Data Pegawai</h1>
            <p class="text-xs text-slate-400 mt-1">Daftar pegawai internal yang berhak meminjam peralatan kantor.</p>
        </div>
        <button @click="openAdd = true" class="px-4 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold transition-all shadow-lg shadow-orange-500/20 flex items-center gap-2 w-fit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Pegawai
        </button>
    </div>

    <!-- Tabel Data Pegawai -->
    <div class="bg-[#141824] border border-white/10 rounded-3xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-white/10 bg-slate-900/50 text-[11px] uppercase tracking-wider text-slate-400">
                        <th class="p-4 pl-6">#</th>
                        <th class="p-4">Nama Pegawai</th>
                        <th class="p-4">Departemen / Divisi</th>
                        <th class="p-4">No. Telepon / WhatsApp</th>
                        <th class="p-4 pr-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-xs text-slate-300">
                    @forelse($employees as $index => $employee)
                    <tr class="hover:bg-slate-800/40 transition-colors">
                        <td class="p-4 pl-6 font-semibold">{{ $index + 1 }}</td>
                        <td class="p-4 font-bold text-white">{{ $employee->name }}</td>
                        <td class="p-4 text-slate-400">{{ $employee->department }}</td>
                        <td class="p-4 font-mono text-slate-300">{{ $employee->phone ?? '-' }}</td>
                        <td class="p-4 pr-6 text-right space-x-2">
                            <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/20 transition-all btn-delete">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-slate-500">Belum ada data pegawai.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH PEGAWAI -->
    <div x-show="openAdd" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm p-4" style="display: none;">
        <div class="bg-[#141824] border border-white/10 rounded-3xl p-6 w-full max-w-md shadow-2xl">
            <h3 class="text-lg font-bold text-white mb-4 font-heading">Tambah Pegawai Baru</h3>
            <form action="{{ route('employees.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-orange-500" placeholder="Contoh: Budi Santoso">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1">Departemen</label>
                    <input type="text" name="department" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-orange-500" placeholder="Contoh: IT Support / Marketing">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1">No. Telepon</label>
                    <input type="text" name="phone" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-orange-500" placeholder="Contoh: 081234567890">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openAdd = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 text-xs hover:bg-slate-700">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-orange-500 text-white text-xs hover:bg-orange-600 font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection