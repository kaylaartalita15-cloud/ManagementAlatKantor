@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{ openAdd: false }">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white font-heading">Kelola Peminjaman Alat</h1>
            <p class="text-xs text-slate-400 mt-1">Pencatatan transaksi peminjaman dan pengembalian perangkat kantor.</p>
        </div>
        <button @click="openAdd = true" class="px-4 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold transition-all shadow-lg shadow-orange-500/20 flex items-center gap-2 w-fit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Catat Peminjaman Baru
        </button>
    </div>

    <!-- Tabel Peminjaman Aktif -->
    <div class="bg-[#141824] border border-white/10 rounded-3xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-white/10 bg-slate-900/50 text-[11px] uppercase tracking-wider text-slate-400">
                        <th class="p-4 pl-6">#</th>
                        <th class="p-4">Pegawai Peminjam</th>
                        <th class="p-4">Peralatan</th>
                        <th class="p-4">Tgl Pinjam</th>
                        <th class="p-4">Rencana Kembali</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 pr-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-xs text-slate-300">
                    @forelse($loans as $index => $loan)
                    <tr class="hover:bg-slate-800/40 transition-colors">
                        <td class="p-4 pl-6 font-semibold">{{ $index + 1 }}</td>
                        <td class="p-4 font-bold text-white">{{ $loan->employee->name ?? '-' }}</td>
                        <td class="p-4 text-orange-400">{{ $loan->equipment->name ?? '-' }}</td>
                        <td class="p-4">{{ $loan->borrowed_date }}</td>
                        <td class="p-4">{{ $loan->return_date }}</td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                {{ $loan->status }}
                            </span>
                        </td>
                        <td class="p-4 pr-6 text-right space-x-2">
                            <form action="{{ route('loans.destroy', $loan->id) }}" method="POST" class="inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 border border-emerald-500/20 transition-all">Selesai/Kembali</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-500">Tidak ada transaksi peminjaman aktif saat ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL CATAT PEMINJAMAN -->
    <div x-show="openAdd" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm p-4" style="display: none;">
        <div class="bg-[#141824] border border-white/10 rounded-3xl p-6 w-full max-w-lg shadow-2xl">
            <h3 class="text-lg font-bold text-white mb-4 font-heading">Form Transaksi Peminjaman</h3>
            <form action="{{ route('loans.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1">Pilih Pegawai</label>
                    <select name="employee_id" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-orange-500">
                        <option value="">-- Pilih Pegawai --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->department }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1">Pilih Peralatan (Tersedia)</label>
                    <select name="equipment_id" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-orange-500">
                        <option value="">-- Pilih Alat --</option>
                        @foreach($equipment as $eq)
                            <option value="{{ $eq->id }}">{{ $eq->name }} (SN: {{ $eq->serial_number }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1">Tanggal Pinjam</label>
                        <input type="date" name="borrowed_date" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-orange-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1">Rencana Pengembalian</label>
                        <input type="date" name="return_date" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-orange-500">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openAdd = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 text-xs hover:bg-slate-700">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-orange-500 text-white text-xs hover:bg-orange-600 font-bold">Proses Pinjam</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection