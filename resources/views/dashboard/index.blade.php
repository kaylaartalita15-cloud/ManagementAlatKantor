@extends('layouts.app')

@section('content')
    <!-- TOP HEADER BAR -->
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h1 class="text-2xl lg:text-3xl font-extrabold text-white tracking-tight font-heading">
                Management Alat Kantor
            </h1>
            <span class="text-xs px-2.5 py-1 rounded-full bg-slate-800 text-slate-400 border border-white/10 font-medium">
                Inventory v2.4
            </span>
        </div>
    </header>

    <!-- TOP WIDGET GRID (3 CARDS) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5">
        <!-- CARD 1: ORDERS / PEMINJAMAN (BLUE) -->
        <div class="lg:col-span-4 rounded-3xl bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 p-6 text-white shadow-xl shadow-blue-900/20 flex flex-col justify-between min-h-[220px]">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-blue-100 tracking-wide">Permintaan Alat (Orders)</span>
            </div>
            <div class="grid grid-cols-4 items-end gap-2 mt-4">
                <div class="flex flex-col items-center">
                    <span class="text-xs text-blue-200/90 mb-1">Terlambat</span>
                    <span class="text-2xl font-bold font-heading">1</span>
                </div>
                <div class="flex flex-col items-center">
                    <span class="text-xs text-blue-200/90 mb-1">Kembali</span>
                    <span class="text-2xl font-bold font-heading">3</span>
                </div>
                <div class="flex flex-col items-center">
                    <span class="text-xs text-blue-200/90 mb-1">Proses</span>
                    <span class="text-2xl font-bold font-heading">14</span>
                </div>
                <div class="flex flex-col items-center">
                    <span class="text-xs text-blue-200/90 mb-1">Selesai</span>
                    <span class="text-2xl font-bold font-heading">94</span>
                </div>
            </div>
        </div>

        <!-- CARD 2: STOCK (ORANGE) -->
        <div class="lg:col-span-4 rounded-3xl bg-gradient-to-br from-orange-500 via-orange-600 to-amber-700 p-6 text-white shadow-xl shadow-orange-900/20 flex flex-col justify-between min-h-[220px]">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-orange-100 tracking-wide">Status Stok Alat</span>
            </div>
            <div class="flex items-center justify-between mt-2">
                <div class="space-y-2 text-xs font-medium">
                    <div>Tersedia: 120 Unit</div>
                    <div>Dipinjam: 14 Unit</div>
                </div>
                <div class="text-right">
                    <span class="text-3xl font-black font-heading text-white">134</span>
                    <p class="text-[10px] text-orange-100/80 uppercase tracking-wider font-semibold">Total Unit</p>
                </div>
            </div>
        </div>

        <!-- CARD 3: INFO PANEL -->
        <div class="lg:col-span-4 rounded-3xl bg-[#141824] border border-white/10 p-5 text-white flex flex-col justify-between min-h-[220px]">
            <div class="flex items-center justify-between pb-2 border-b border-white/5">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Informasi Sistem</span>
            </div>
            <div class="py-3">
                <h3 class="text-base font-bold text-white font-heading">PT Cakrawala Teknologi Nusantara</h3>
                <p class="text-xs text-slate-400 mt-1">Sistem Manajemen Peminjaman Peralatan Internal Berbasis Laravel.</p>
            </div>
        </div>
    </div>
@endsection