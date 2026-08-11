@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-extrabold text-white font-heading">Riwayat Peminjaman Alat</h1>
        <p class="text-xs text-slate-400 mt-1">Arsip lengkap seluruh transaksi peminjaman yang pernah tercatat di sistem.</p>
    </div>

    <!-- Tabel Riwayat -->
    <div class="bg-[#141824] border border-white/10 rounded-3xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-white/10 bg-slate-900/50 text-[11px] uppercase tracking-wider text-slate-400">
                        <th class="p-4 pl-6">#</th>
                        <th class="p-4">Pegawai</th>
                        <th class="p-4">Peralatan</th>
                        <th class="p-4">Tgl Pinjam</th>
                        <th class="p-4">Tgl Kembali</th>
                        <th class="p-4 pr-6">Status Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-xs text-slate-300">
                    @forelse($historyLoans as $index => $history)
                    <tr class="hover:bg-slate-800/40 transition-colors">
                        <td class="p-4 pl-6 font-semibold">{{ $index + 1 }}</td>
                        <td class="p-4 font-bold text-white">{{ $history->employee->name ?? '-' }}</td>
                        <td class="p-4 text-slate-300">{{ $history->equipment->name ?? '-' }}</td>
                        <td class="p-4">{{ $history->borrowed_date }}</td>
                        <td class="p-4">{{ $history->return_date }}</td>
                        <td class="p-4 pr-6">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-slate-800 text-slate-300 border border-slate-700">
                                {{ $history->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-500">Belum ada riwayat transaksi tersimpan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection