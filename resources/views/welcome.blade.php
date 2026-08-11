<!DOCTYPE html>
<html lang="id" class="dark h-full bg-[#08090e]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Management Alat Kantor - Inventory Dashboard</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-heading {
            font-family: 'Outfit', sans-serif;
        }
    </style>
</head>
<body class="h-full bg-[#08090e] text-slate-100 antialiased selection:bg-orange-500 selection:text-white relative overflow-x-hidden"
      x-data="inventoryApp()">

    <!-- Ambient Gradient Backdrops -->
    <div class="fixed top-0 left-0 right-0 h-[500px] pointer-events-none z-0 opacity-40 bg-ambient-glow"></div>
    <div class="fixed top-12 left-1/4 w-[500px] h-[500px] ambient-orange-spot pointer-events-none blur-3xl opacity-30"></div>
    <div class="fixed bottom-10 right-10 w-[600px] h-[600px] ambient-blue-spot pointer-events-none blur-3xl opacity-30"></div>

    <!-- Main Container Frame -->
    <div class="relative z-10 min-h-screen p-3 md:p-6 lg:p-8 flex flex-col justify-center items-center">
        
        <!-- App Outer Shell -->
        <div class="w-full max-w-[1550px] bg-[#0d0f18]/90 backdrop-blur-2xl rounded-3xl border border-white/10 shadow-2xl overflow-hidden flex flex-col min-h-[920px]">
            
            <!-- Main Content Layout (Sidebar + Main Area) -->
            <div class="flex flex-1 overflow-hidden">

                <!-- LEFT SIDEBAR -->
                <aside class="w-20 lg:w-24 bg-[#0a0b12]/80 border-r border-white/5 flex flex-col items-center justify-between py-6 z-20 shrink-0">
                    <!-- Logo Icon -->
                    <div class="flex flex-col items-center gap-2 group cursor-pointer" @click="resetFilters()">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-orange-600 via-amber-500 to-orange-400 flex items-center justify-center shadow-lg shadow-orange-500/20 group-hover:scale-105 transition-transform duration-300">
                            <!-- Cubes Icon -->
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Navigation Vertical Buttons -->
                    <nav class="flex flex-col items-center gap-3 my-auto">
                        <!-- Dashboard (Active) -->
                        <button class="w-12 h-12 rounded-2xl bg-[#1d2232] border border-orange-500/40 text-orange-400 flex items-center justify-center shadow-lg shadow-orange-500/10 relative group transition-all" title="Dashboard Utama">
                            <span class="absolute right-0 top-1/2 -translate-y-1/2 w-1.5 h-6 bg-orange-500 rounded-l-full"></span>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                        </button>

                        <!-- Home -->
                        <button class="w-12 h-12 rounded-2xl hover:bg-slate-800/60 text-slate-400 hover:text-slate-200 flex items-center justify-center transition-all" title="Beranda Office">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </button>

                        <!-- Inventory Box (Daftar Alat) -->
                        <button @click="scrollToTable()" class="w-12 h-12 rounded-2xl hover:bg-slate-800/60 text-slate-400 hover:text-slate-200 flex items-center justify-center transition-all relative" title="Inventaris Alat Kantor">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                        </button>

                        <!-- Procurement Bag -->
                        <button @click="openAddModal()" class="w-12 h-12 rounded-2xl hover:bg-slate-800/60 text-slate-400 hover:text-slate-200 flex items-center justify-center transition-all" title="Tambah Pengadaan Baru">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </button>

                        <!-- Schedule / Maintenance -->
                        <button class="w-12 h-12 rounded-2xl hover:bg-slate-800/60 text-slate-400 hover:text-slate-200 flex items-center justify-center transition-all" title="Jadwal Perawatan & Servis">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </button>

                        <!-- Audit Check -->
                        <button class="w-12 h-12 rounded-2xl hover:bg-slate-800/60 text-slate-400 hover:text-slate-200 flex items-center justify-center transition-all" title="Stock Opname & Audit">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </button>

                        <!-- Reports / Documents -->
                        <button class="w-12 h-12 rounded-2xl hover:bg-slate-800/60 text-slate-400 hover:text-slate-200 flex items-center justify-center transition-all" title="Laporan Inventaris">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </button>

                        <!-- Activity Logs -->
                        <button class="w-12 h-12 rounded-2xl hover:bg-slate-800/60 text-slate-400 hover:text-slate-200 flex items-center justify-center transition-all" title="Riwayat Peminjaman">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                            </svg>
                        </button>
                    </nav>

                    <!-- Bottom Profile & Settings -->
                    <div class="flex flex-col items-center gap-3">
                        <button class="w-10 h-10 rounded-xl hover:bg-slate-800 text-slate-400 hover:text-slate-200 flex items-center justify-center transition-all" title="Pengaturan Sistem">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                        <div class="relative group cursor-pointer">
                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=200&auto=format&fit=crop" 
                                 alt="Kayla Artalita" 
                                 class="w-11 h-11 rounded-2xl object-cover ring-2 ring-orange-500/40 shadow-md">
                            <span class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-500 border-2 border-[#0a0b12] rounded-full"></span>
                        </div>
                    </div>
                </aside>

                <!-- MAIN WORKSPACE CONTENT -->
                <main class="flex-1 flex flex-col overflow-y-auto p-4 md:p-6 lg:p-8 space-y-6">

                    <!-- TOP HEADER BAR -->
                    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <!-- Left: Page Title -->
                        <div class="flex items-center gap-3">
                            <h1 class="text-2xl lg:text-3xl font-extrabold text-white tracking-tight font-heading">
                                Management Alat Kantor
                            </h1>
                            <span class="text-xs px-2.5 py-1 rounded-full bg-slate-800 text-slate-400 border border-white/10 font-medium">
                                Inventory v2.4
                            </span>
                        </div>

                        <!-- Right Controls: Location Dropdown, Date Selector, Search, Bell -->
                        <div class="flex flex-wrap items-center gap-3">
                            <!-- Location Dropdown -->
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-900/90 border border-slate-700/60 text-slate-300 text-xs font-medium hover:bg-slate-800 transition-all shadow-sm">
                                    <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h5m-5 0V9m0 0h2m-2 0h-2m2 0V7m0 0h2m-2 0h-2"/>
                                    </svg>
                                    <span x-text="selectedLocation">Kantor Pusat: Jakarta HQ (Gudang Utama)</span>
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                                <div x-show="open" @click.outside="open = false" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     class="absolute right-0 mt-2 w-72 rounded-xl bg-[#141824] border border-white/10 shadow-2xl py-2 z-50">
                                    <div class="px-3 py-1.5 text-[11px] font-semibold uppercase text-slate-500 tracking-wider">Pilih Cabang / Gudang</div>
                                    <template x-for="loc in locations" :key="loc">
                                        <button @click="selectedLocation = loc; open = false" 
                                                class="w-full text-left px-4 py-2 text-xs text-slate-300 hover:bg-slate-800 hover:text-white flex items-center justify-between">
                                            <span x-text="loc"></span>
                                            <svg x-show="selectedLocation === loc" class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <!-- Date Filter Button -->
                            <button class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-900/90 border border-slate-700/60 text-slate-300 text-xs font-medium hover:bg-slate-800 transition-all">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Agustus 2026</span>
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <!-- Quick Search Button -->
                            <button @click="focusSearch()" class="p-2 rounded-xl bg-slate-900/90 border border-slate-700/60 text-slate-400 hover:text-white hover:bg-slate-800 transition-all" title="Cari Alat Kantor">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </button>

                            <!-- Notification Bell -->
                            <button class="p-2 rounded-xl bg-slate-900/90 border border-slate-700/60 text-slate-400 hover:text-white hover:bg-slate-800 transition-all relative" title="Notifikasi Pengadaan & Servis">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-orange-500 rounded-full animate-ping"></span>
                                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-orange-500 rounded-full"></span>
                            </button>

                            <!-- View Settings -->
                            <button class="p-2 rounded-xl bg-slate-900/90 border border-slate-700/60 text-slate-400 hover:text-white hover:bg-slate-800 transition-all" title="Tampilan Tatanan">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                                </svg>
                            </button>
                        </div>
                    </header>

                    <!-- TOP WIDGET GRID (3 CARDS IN ROW) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5">
                        
                        <!-- CARD 1: ORDERS / PERMINTAAN ALAT (VIBRANT ELECTRIC BLUE) -->
                        <div class="lg:col-span-4 rounded-3xl bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 p-6 text-white shadow-xl shadow-blue-900/20 relative overflow-hidden flex flex-col justify-between min-h-[220px]">
                            <!-- Header & Filter -->
                            <div class="flex items-center justify-between z-10">
                                <span class="text-sm font-semibold text-blue-100 tracking-wide">Permintaan Alat (Orders)</span>
                                <button class="p-1.5 rounded-lg bg-white/10 hover:bg-white/20 transition-all text-white">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                                    </svg>
                                </button>
                            </div>

                            <!-- Stat Columns & Visual Graph Overlay -->
                            <div class="grid grid-cols-4 items-end gap-2 mt-4 z-10">
                                <!-- Overdue -->
                                <div class="flex flex-col items-center">
                                    <span class="text-xs text-blue-200/90 mb-1">Terlambat</span>
                                    <span class="text-2xl font-bold font-heading">1</span>
                                    <div class="w-full bg-blue-950/40 rounded-lg h-16 mt-2 relative overflow-hidden">
                                        <div class="absolute bottom-0 left-0 right-0 h-[25%] bg-blue-400 rounded-t"></div>
                                    </div>
                                </div>
                                <!-- Returns -->
                                <div class="flex flex-col items-center">
                                    <span class="text-xs text-blue-200/90 mb-1">Pengembalian</span>
                                    <span class="text-2xl font-bold font-heading">3</span>
                                    <div class="w-full bg-blue-950/40 rounded-lg h-24 mt-2 relative overflow-hidden pattern-striped-blue">
                                        <div class="absolute bottom-0 left-0 right-0 h-[45%] bg-blue-400/80 rounded-t"></div>
                                    </div>
                                </div>
                                <!-- In Progress -->
                                <div class="flex flex-col items-center">
                                    <span class="text-xs text-blue-200/90 mb-1">Diproses</span>
                                    <span class="text-2xl font-bold font-heading">14</span>
                                    <div class="w-full bg-blue-950/40 rounded-lg h-32 mt-2 relative overflow-hidden pattern-dots-blue">
                                        <div class="absolute bottom-0 left-0 right-0 h-[70%] bg-blue-300/90 rounded-t"></div>
                                    </div>
                                </div>
                                <!-- Completed -->
                                <div class="flex flex-col items-center">
                                    <span class="text-xs text-blue-200/90 mb-1">Selesai</span>
                                    <span class="text-2xl font-bold font-heading">94</span>
                                    <div class="w-full bg-blue-950/40 rounded-lg h-40 mt-2 relative overflow-hidden">
                                        <div class="absolute bottom-0 left-0 right-0 h-[92%] bg-gradient-to-t from-blue-300 to-white rounded-t shadow-md"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CARD 2: STOCK / STATUS STOK (NEON ORANGE GRADIENT) -->
                        <div class="lg:col-span-4 rounded-3xl bg-gradient-to-br from-orange-500 via-orange-600 to-amber-700 p-6 text-white shadow-xl shadow-orange-900/20 relative overflow-hidden flex flex-col justify-between min-h-[220px]">
                            <!-- Header & Filter -->
                            <div class="flex items-center justify-between z-10">
                                <span class="text-sm font-semibold text-orange-100 tracking-wide">Status Stok Alat</span>
                                <button class="p-1.5 rounded-lg bg-white/10 hover:bg-white/20 transition-all text-white">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                                    </svg>
                                </button>
                            </div>

                            <!-- Legend & Donut Chart Layout -->
                            <div class="flex items-center justify-between mt-2 z-10">
                                <!-- Legend List -->
                                <div class="space-y-2 text-xs font-medium">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-slate-900"></span>
                                        <span class="text-orange-100">Tersedia (In Stock)</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-amber-950"></span>
                                        <span class="text-orange-200/80">Habis (Out of Stock)</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-black/40"></span>
                                        <span class="text-orange-200/80">Hampir Habis (Low Stock)</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-orange-950/60"></span>
                                        <span class="text-orange-200/70">Afkir / Perbaikan</span>
                                    </div>
                                </div>

                                <!-- Large Graphic Donut Arc with Count -->
                                <div class="relative w-36 h-36 flex items-center justify-center">
                                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                        <!-- Donut background -->
                                        <circle cx="50" cy="50" r="40" stroke="rgba(0,0,0,0.25)" stroke-width="18" fill="none"/>
                                        <!-- Donut value segment -->
                                        <circle cx="50" cy="50" r="40" stroke="#0f172a" stroke-width="18" stroke-dasharray="190 250" fill="none" stroke-linecap="round"/>
                                        <circle cx="50" cy="50" r="40" stroke="rgba(255,255,255,0.4)" stroke-width="18" stroke-dasharray="30 250" stroke-dashoffset="-190" fill="none"/>
                                    </svg>
                                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                                        <span class="text-2xl font-black font-heading text-white">134</span>
                                        <span class="text-[10px] text-orange-100/80 uppercase tracking-wider font-semibold">Total Unit</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CARD 3: ITEM SPOTLIGHT & DETAIL PANEL (DARK GLASS CARD ON RIGHT) -->
                        <div class="lg:col-span-4 rounded-3xl glass-panel p-5 text-white flex flex-col justify-between relative overflow-hidden border border-white/10 min-h-[220px]">
                            <!-- Header & Expand -->
                            <div class="flex items-center justify-between pb-2 border-b border-white/5">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Detail Alat Terpilih</span>
                                <button @click="openDetailModal()" class="p-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 transition-all" title="Buka Detail Lengkap">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                </button>
                            </div>

                            <!-- Selected Equipment Showcase Content -->
                            <div class="flex items-center gap-4 py-3">
                                <!-- Equipment Image Container -->
                                <div class="w-28 h-28 rounded-2xl bg-gradient-to-b from-slate-800 to-slate-900 border border-white/10 p-2 shrink-0 flex items-center justify-center overflow-hidden shadow-lg relative group">
                                    <img :src="selectedItem.image" :alt="selectedItem.name" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                                </div>

                                <!-- Equipment Details -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <span class="text-[11px] font-semibold text-slate-400 truncate" x-text="'SKU: ' + selectedItem.sku">SKU: OFC-PR-8821</span>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-500/20 text-blue-400 border border-blue-500/30" x-text="selectedItem.status">Tersedia</span>
                                    </div>
                                    <h3 class="text-base font-bold text-white truncate font-heading" x-text="selectedItem.name">HP Color LaserJet Pro M479</h3>
                                    <p class="text-xs text-slate-400 truncate" x-text="selectedItem.storage">Lokasi: Gudang Utama Lt. 1</p>

                                    <!-- Meta Info Pill Grid -->
                                    <div class="grid grid-cols-2 gap-2 mt-3 pt-2 border-t border-white/5 text-[11px]">
                                        <div>
                                            <span class="text-slate-500 block">Penanggung Jawab</span>
                                            <span class="font-medium text-slate-200 truncate block" x-text="selectedItem.assigned">Robert Albert</span>
                                        </div>
                                        <div>
                                            <span class="text-slate-500 block">Harga Satuan</span>
                                            <span class="font-bold text-orange-400 truncate block" x-text="selectedItem.formattedCost">Rp 14.500.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- WIDGET GRID ROW 2: LOGISTICS & DISTRIBUTION MAP -->
                    <div class="rounded-3xl glass-panel p-6 relative overflow-hidden border border-white/10">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-orange-500/20 text-orange-400 border border-orange-500/30 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-white font-heading">Distribusi & Pergerakan Alat Kantor</h2>
                                    <p class="text-xs text-slate-400">Peta lokasi cabang & pergerakan unit alat kantor secara real-time</p>
                                </div>
                            </div>
                            <button @click="openLogisticsModal()" class="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 transition-all flex items-center gap-1.5 text-xs font-medium">
                                <span>Detail Distribusi</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Stylized Map Graphic Box -->
                        <div class="w-full h-64 rounded-2xl bg-[#090b12] border border-white/5 relative overflow-hidden flex items-center justify-center">
                            <!-- Background Map Image SVG -->
                            <svg class="absolute inset-0 w-full h-full opacity-25 text-slate-600" fill="currentColor" viewBox="0 0 1000 400">
                                <path d="M150,120 Q200,80 250,110 T350,140 T450,100 T550,130 T650,90 T750,120 T850,100 L900,200 L800,280 L700,260 L600,300 L500,270 L400,290 L300,250 L200,280 Z" fill="rgba(30, 41, 59, 0.5)"/>
                                <circle cx="280" cy="180" r="40" fill="rgba(59, 130, 246, 0.1)"/>
                                <circle cx="520" cy="220" r="50" fill="rgba(249, 115, 22, 0.1)"/>
                                <circle cx="720" cy="170" r="30" fill="rgba(59, 130, 246, 0.1)"/>
                            </svg>

                            <!-- Route Animated Lines -->
                            <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 1000 300">
                                <path d="M 280 160 Q 400 110 520 200" fill="none" stroke="#3b82f6" stroke-width="2" stroke-dasharray="6,6" class="animate-pulse"/>
                                <path d="M 520 200 Q 620 140 720 160" fill="none" stroke="#f97316" stroke-width="2" stroke-dasharray="6,6"/>
                            </svg>

                            <!-- Interactive Location Pins -->
                            <!-- Jakarta HQ Pin -->
                            <div class="absolute left-[28%] top-[50%] -translate-x-1/2 -translate-y-1/2 flex flex-col items-center group cursor-pointer">
                                <div class="w-6 h-6 rounded-full bg-blue-500/30 border-2 border-blue-400 flex items-center justify-center animate-bounce">
                                    <div class="w-2.5 h-2.5 rounded-full bg-blue-400"></div>
                                </div>
                                <span class="mt-1 text-[11px] font-bold px-2 py-0.5 rounded-md bg-slate-900/90 text-blue-300 border border-blue-500/30 shadow-lg">
                                    Jakarta HQ (Gudang Utama)
                                </span>
                            </div>

                            <!-- Active Delivery Floating Chip -->
                            <div class="absolute left-[40%] top-[35%] -translate-x-1/2 -translate-y-1/2 flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-600/90 text-white text-xs font-semibold shadow-xl border border-blue-400/40 backdrop-blur-md">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                <span>Pengiriman Printer HP (2d)</span>
                            </div>

                            <!-- Surabaya Branch Pin -->
                            <div class="absolute left-[52%] top-[65%] -translate-x-1/2 -translate-y-1/2 flex flex-col items-center group cursor-pointer">
                                <div class="w-6 h-6 rounded-full bg-orange-500/30 border-2 border-orange-400 flex items-center justify-center">
                                    <div class="w-2.5 h-2.5 rounded-full bg-orange-400"></div>
                                </div>
                                <span class="mt-1 text-[11px] font-bold px-2 py-0.5 rounded-md bg-slate-900/90 text-orange-300 border border-orange-500/30 shadow-lg">
                                    Cabang Surabaya (42 Unit)
                                </span>
                            </div>

                            <!-- Bali Hub Pin -->
                            <div class="absolute left-[72%] top-[52%] -translate-x-1/2 -translate-y-1/2 flex flex-col items-center group cursor-pointer">
                                <div class="w-5 h-5 rounded-full bg-emerald-500/30 border-2 border-emerald-400 flex items-center justify-center">
                                    <div class="w-2 h-2 rounded-full bg-emerald-400"></div>
                                </div>
                                <span class="mt-1 text-[11px] font-bold px-2 py-0.5 rounded-md bg-slate-900/90 text-emerald-300 border border-emerald-500/30 shadow-lg">
                                    Hub Bali (18 Unit)
                                </span>
                            </div>

                            <!-- Bottom Left Status Ticker -->
                            <div class="absolute bottom-3 left-3 flex items-center gap-3 bg-slate-900/90 backdrop-blur-md px-3.5 py-2 rounded-xl border border-white/10 text-xs">
                                <span class="text-slate-400">Pengiriman Terakhir:</span>
                                <div class="flex items-center gap-1.5">
                                    <img src="https://images.unsplash.com/photo-1612815154858-60aa4c59eaa6?q=80&w=100&auto=format&fit=crop" class="w-6 h-6 rounded-md object-cover">
                                    <span class="font-semibold text-slate-200">2x Printer LaserJet</span>
                                    <span class="text-[10px] text-amber-400 bg-amber-500/10 px-1.5 py-0.5 rounded border border-amber-500/20">Transit</span>
                                </div>
                                <div class="flex -space-x-1 ml-2">
                                    <div class="w-5 h-5 rounded-full bg-slate-700 border border-slate-900 flex items-center justify-center text-[9px] text-slate-300 font-bold">+40</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- WIDGET GRID ROW 3: PRODUCT LIST TABLE -->
                    <div id="productTableSection" class="rounded-3xl glass-panel p-6 relative overflow-hidden border border-white/10 flex flex-col space-y-4">
                        
                        <!-- Table Header & Controls -->
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div>
                                <h2 class="text-xl font-extrabold text-white font-heading tracking-tight">Daftar Alat Kantor (Product List)</h2>
                                <p class="text-xs text-slate-400">Total <span class="text-orange-400 font-semibold" x-text="filteredItems.length"></span> unit inventaris aktif terdaftar</p>
                            </div>

                            <!-- Filter & Search Controls -->
                            <div class="flex flex-wrap items-center gap-2.5">
                                <!-- Search Input -->
                                <div class="relative w-full sm:w-64">
                                    <input type="text" 
                                           x-model="searchQuery" 
                                           x-ref="searchInput"
                                           placeholder="Cari nama alat, SKU..." 
                                           class="w-full pl-9 pr-4 py-2 rounded-xl bg-slate-900/90 border border-slate-700/60 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-orange-500/80 focus:ring-1 focus:ring-orange-500/80 transition-all">
                                    <svg class="w-4 h-4 text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>

                                <!-- Category Dropdown -->
                                <select x-model="categoryFilter" class="px-3 py-2 rounded-xl bg-slate-900/90 border border-slate-700/60 text-xs text-slate-300 focus:outline-none focus:border-orange-500">
                                    <option value="all">Semua Kategori</option>
                                    <option value="Elektronik">Elektronik & IT</option>
                                    <option value="Furniture">Furniture Kantor</option>
                                    <option value="Perangkat Rapat">Perangkat Rapat</option>
                                    <option value="Supplies">Supplies Kantor</option>
                                </select>

                                <!-- Supplier Dropdown -->
                                <select x-model="supplierFilter" class="px-3 py-2 rounded-xl bg-slate-900/90 border border-slate-700/60 text-xs text-slate-300 focus:outline-none focus:border-orange-500">
                                    <option value="all">Semua Supplier</option>
                                    <option value="Junt Corp">Junt Corp</option>
                                    <option value="Theta Office">Theta Office</option>
                                    <option value="Dell Inc">Dell Inc</option>
                                    <option value="Epson ID">Epson ID</option>
                                    <option value="Fellowes">Fellowes</option>
                                </select>

                                <!-- Storage Dropdown -->
                                <select x-model="storageFilter" class="px-3 py-2 rounded-xl bg-slate-900/90 border border-slate-700/60 text-xs text-slate-300 focus:outline-none focus:border-orange-500">
                                    <option value="all">Semua Lokasi Storage</option>
                                    <option value="Gudang Utama Lt. 1">Gudang Utama Lt. 1</option>
                                    <option value="Ruang IT Lt. 3">Ruang IT Lt. 3</option>
                                    <option value="Ruang Direksi">Ruang Direksi</option>
                                </select>

                                <!-- Export CSV -->
                                <button @click="exportCSV()" class="p-2 rounded-xl bg-slate-900/90 border border-slate-700/60 text-slate-400 hover:text-white hover:bg-slate-800 transition-all" title="Ekspor Data CSV">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                </button>

                                <!-- Add Item Action Button -->
                                <button @click="openAddModal()" class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-bold text-xs shadow-lg shadow-orange-500/20 transition-all flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span>Tambah Alat</span>
                                </button>
                            </div>
                        </div>

                        <!-- Data Table -->
                        <div class="overflow-x-auto rounded-2xl border border-white/5 bg-[#0a0c14]">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="bg-slate-900/80 text-slate-400 font-semibold border-b border-white/10 uppercase tracking-wider text-[11px]">
                                        <th class="py-3.5 px-4 w-10 text-center">
                                            <input type="checkbox" class="rounded bg-slate-800 border-slate-700 text-orange-500 focus:ring-0 cursor-pointer">
                                        </th>
                                        <th class="py-3.5 px-4">Nama Alat & SKU</th>
                                        <th class="py-3.5 px-4">Supplier</th>
                                        <th class="py-3.5 px-4">Kategori</th>
                                        <th class="py-3.5 px-4 text-right">Harga Satuan</th>
                                        <th class="py-3.5 px-4 text-center">Stok (Unit)</th>
                                        <th class="py-3.5 px-4 text-right">Total Nilai</th>
                                        <th class="py-3.5 px-4 text-center">Level Kebutuhan</th>
                                        <th class="py-3.5 px-4 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/5 text-slate-300">
                                    <template x-for="item in filteredItems" :key="item.id">
                                        <tr @click="selectItem(item)" 
                                            :class="selectedItem.id === item.id ? 'bg-orange-500/10 border-l-4 border-l-orange-500' : 'hover:bg-slate-900/50'"
                                            class="cursor-pointer transition-colors duration-150">
                                            <td class="py-3.5 px-4 text-center" @click.stop>
                                                <input type="checkbox" class="rounded bg-slate-800 border-slate-700 text-orange-500 focus:ring-0 cursor-pointer">
                                            </td>
                                            <!-- Product Title + SKU + Image -->
                                            <td class="py-3.5 px-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-10 h-10 rounded-xl bg-slate-800 p-1 border border-white/10 flex items-center justify-center shrink-0 overflow-hidden">
                                                        <img :src="item.image" :alt="item.name" class="w-full h-full object-contain">
                                                    </div>
                                                    <div class="min-w-0">
                                                        <div class="font-bold text-white text-sm truncate font-heading" x-text="item.name"></div>
                                                        <div class="text-[11px] text-slate-500 font-mono" x-text="'SKU ' + item.sku"></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <!-- Supplier -->
                                            <td class="py-3.5 px-4 text-slate-400 font-medium" x-text="item.supplier"></td>
                                            <!-- Kategori -->
                                            <td class="py-3.5 px-4">
                                                <span class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 border border-slate-700/50 text-[11px]" x-text="item.category"></span>
                                            </td>
                                            <!-- Cost -->
                                            <td class="py-3.5 px-4 text-right font-medium text-slate-300" x-text="item.formattedCost"></td>
                                            <!-- On Hand -->
                                            <td class="py-3.5 px-4 text-center font-bold text-slate-100" x-text="item.stock"></td>
                                            <!-- Total Value -->
                                            <td class="py-3.5 px-4 text-right font-bold text-orange-400" x-text="item.formattedTotal"></td>
                                            <!-- Demand Level Badge -->
                                            <td class="py-3.5 px-4 text-center">
                                                <template x-if="item.demand === 'High'">
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-500/20 text-blue-400 border border-blue-500/30 text-[10px] font-bold">
                                                        <span>✦ High</span>
                                                    </span>
                                                </template>
                                                <template x-if="item.demand === 'Low'">
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-orange-500/20 text-orange-400 border border-orange-500/30 text-[10px] font-bold">
                                                        <span>✦ Low</span>
                                                    </span>
                                                </template>
                                                <template x-if="item.demand === 'Normal'">
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-800 text-slate-400 border border-slate-700 text-[10px] font-bold">
                                                        <span>✦ Normal</span>
                                                    </span>
                                                </template>
                                            </td>
                                            <!-- Actions Column -->
                                            <td class="py-3.5 px-4 text-center" @click.stop>
                                                <button @click="selectItem(item); openDetailModal()" class="p-1.5 rounded-lg hover:bg-slate-800 text-slate-400 hover:text-white transition-all">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                    </div>

                </main>
            </div>
        </div>
    </div>

    <!-- MODAL 1: TAMBAH ALAT KANTOR BARU -->
    <div x-show="isAddModalOpen" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         style="display: none;">
        <div class="w-full max-w-lg bg-[#111422] rounded-3xl border border-white/10 shadow-2xl p-6 space-y-5 text-white"
             @click.outside="isAddModalOpen = false">
            <div class="flex items-center justify-between pb-3 border-b border-white/10">
                <h3 class="text-lg font-bold font-heading">Tambah Alat Kantor Baru</h3>
                <button @click="isAddModalOpen = false" class="p-1 rounded-lg bg-slate-800 text-slate-400 hover:text-white">
                    ✕
                </button>
            </div>
            
            <form @submit.prevent="saveNewItem()" class="space-y-4 text-xs">
                <div>
                    <label class="block text-slate-400 mb-1 font-medium">Nama Alat / Perangkat</label>
                    <input type="text" x-model="newItem.name" required placeholder="Contoh: Printer Canon Maxify GX7070" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-orange-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-400 mb-1 font-medium">Kategori</label>
                        <select x-model="newItem.category" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white focus:outline-none">
                            <option value="Elektronik">Elektronik & IT</option>
                            <option value="Furniture">Furniture Kantor</option>
                            <option value="Perangkat Rapat">Perangkat Rapat</option>
                            <option value="Supplies">Supplies Kantor</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1 font-medium">Supplier</label>
                        <input type="text" x-model="newItem.supplier" placeholder="PT Teknindo Utama" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white focus:outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-400 mb-1 font-medium">Harga Satuan (Rp)</label>
                        <input type="number" x-model="newItem.cost" required placeholder="12500000" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1 font-medium">Jumlah Stok (Unit)</label>
                        <input type="number" x-model="newItem.stock" required placeholder="5" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-slate-400 mb-1 font-medium">Lokasi Storage / Ruangan</label>
                    <input type="text" x-model="newItem.storage" placeholder="Gudang Utama Lt. 1" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white focus:outline-none">
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-white/10">
                    <button type="button" @click="isAddModalOpen = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 font-semibold hover:bg-slate-700">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 text-white font-bold shadow-lg shadow-orange-500/20 hover:from-orange-600 hover:to-amber-600">
                        Simpan Alat
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: DETAIL SPESIFIKASI & RIWAYAT ALAT -->
    <div x-show="isDetailModalOpen" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md"
         x-transition:enter="transition ease-out duration-200"
         style="display: none;">
        <div class="w-full max-w-2xl bg-[#111422] rounded-3xl border border-white/10 shadow-2xl p-6 space-y-6 text-white"
             @click.outside="isDetailModalOpen = false">
            <div class="flex items-center justify-between pb-3 border-b border-white/10">
                <div class="flex items-center gap-2">
                    <span class="text-xs px-2.5 py-1 rounded-md bg-orange-500/20 text-orange-400 border border-orange-500/30 font-bold" x-text="selectedItem.category"></span>
                    <h3 class="text-lg font-bold font-heading" x-text="selectedItem.name"></h3>
                </div>
                <button @click="isDetailModalOpen = false" class="p-1 rounded-lg bg-slate-800 text-slate-400 hover:text-white">✕</button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-5 bg-slate-900/80 p-4 rounded-2xl border border-white/10 flex items-center justify-center h-48">
                    <img :src="selectedItem.image" :alt="selectedItem.name" class="h-full object-contain">
                </div>
                <div class="md:col-span-7 space-y-3 text-xs">
                    <div class="flex justify-between py-1.5 border-b border-white/5">
                        <span class="text-slate-400">Kode SKU:</span>
                        <span class="font-mono text-white font-bold" x-text="selectedItem.sku"></span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-white/5">
                        <span class="text-slate-400">Supplier:</span>
                        <span class="text-slate-200 font-semibold" x-text="selectedItem.supplier"></span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-white/5">
                        <span class="text-slate-400">Penanggung Jawab:</span>
                        <span class="text-slate-200 font-semibold" x-text="selectedItem.assigned"></span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-white/5">
                        <span class="text-slate-400">Harga Per Unit:</span>
                        <span class="text-orange-400 font-bold" x-text="selectedItem.formattedCost"></span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-white/5">
                        <span class="text-slate-400">Stok Tersedia:</span>
                        <span class="text-white font-bold" x-text="selectedItem.stock + ' Unit'"></span>
                    </div>
                    <div class="flex justify-between py-1.5">
                        <span class="text-slate-400">Lokasi Penyimpanan:</span>
                        <span class="text-slate-200 font-semibold" x-text="selectedItem.storage"></span>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-white/10 flex justify-end">
                <button @click="isDetailModalOpen = false" class="px-5 py-2 rounded-xl bg-slate-800 text-slate-200 font-semibold hover:bg-slate-700">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Alpine.js Application Logic Script -->
    <script>
        function inventoryApp() {
            return {
                searchQuery: '',
                categoryFilter: 'all',
                supplierFilter: 'all',
                storageFilter: 'all',
                selectedLocation: 'Kantor Pusat: Jakarta HQ (Gudang Utama)',
                isAddModalOpen: false,
                isDetailModalOpen: false,
                isLogisticsModalOpen: false,

                locations: [
                    'Kantor Pusat: Jakarta HQ (Gudang Utama)',
                    'Cabang Surabaya (Gudang Timur)',
                    'Hub Bandung (Gudang Barat)',
                    'Cabang Medan (Gudang Sumatra)',
                    'Hub Bali (Gudang Nusa Tenggara)'
                ],

                newItem: {
                    name: '',
                    category: 'Elektronik',
                    supplier: '',
                    cost: '',
                    stock: '',
                    storage: 'Gudang Utama Lt. 1'
                },

                // Complete Office Equipment Items Dataset matching the Reference UI aesthetic!
                items: [
                    {
                        id: 1,
                        name: 'HP Color LaserJet Pro M479fdw',
                        sku: 'OFC-PR-8821',
                        supplier: 'Junt Corp',
                        category: 'Elektronik',
                        cost: 14500000,
                        formattedCost: 'Rp 14.500.000',
                        stock: 12,
                        formattedTotal: 'Rp 174.000.000',
                        demand: 'High',
                        status: 'Tersedia',
                        assigned: 'Robert Albert (IT Dept)',
                        storage: 'Gudang Utama Lt. 1',
                        image: 'https://images.unsplash.com/photo-1612815154858-60aa4c59eaa6?q=80&w=600&auto=format&fit=crop'
                    },
                    {
                        id: 2,
                        name: 'Herman Miller Ergonomic Mesh Chair',
                        sku: 'OFC-CH-4412',
                        supplier: 'Theta Office',
                        category: 'Furniture',
                        cost: 8200000,
                        formattedCost: 'Rp 8.200.000',
                        stock: 16,
                        formattedTotal: 'Rp 131.200.000',
                        demand: 'Low',
                        status: 'Tersedia',
                        assigned: 'Sarah Jenkins (HR)',
                        storage: 'Ruang Direksi',
                        image: 'https://images.unsplash.com/photo-1580481072645-022f9a6d83d0?q=80&w=600&auto=format&fit=crop'
                    },
                    {
                        id: 3,
                        name: 'Epson Smart 4K Laser Conference Projector',
                        sku: 'OFC-PJ-9930',
                        supplier: 'Epson ID',
                        category: 'Perangkat Rapat',
                        cost: 18900000,
                        formattedCost: 'Rp 18.900.000',
                        stock: 8,
                        formattedTotal: 'Rp 151.200.000',
                        demand: 'High',
                        status: 'Tersedia',
                        assigned: 'David Miller (General Affairs)',
                        storage: 'Ruang IT Lt. 3',
                        image: 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=600&auto=format&fit=crop'
                    },
                    {
                        id: 4,
                        name: 'Dell UltraSharp 34" Curved WQHD Monitor',
                        sku: 'OFC-MN-3420',
                        supplier: 'Dell Inc',
                        category: 'Elektronik',
                        cost: 11500000,
                        formattedCost: 'Rp 11.500.000',
                        stock: 24,
                        formattedTotal: 'Rp 276.000.000',
                        demand: 'Normal',
                        status: 'Tersedia',
                        assigned: 'Alex Turner (Dev Team)',
                        storage: 'Ruang IT Lt. 3',
                        image: 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?q=80&w=600&auto=format&fit=crop'
                    },
                    {
                        id: 5,
                        name: 'Fellowes AutoMax 200C Heavy Duty Shredder',
                        sku: 'OFC-SH-1102',
                        supplier: 'Fellowes',
                        category: 'Supplies',
                        cost: 4750000,
                        formattedCost: 'Rp 4.750.000',
                        stock: 15,
                        formattedTotal: 'Rp 71.250.000',
                        demand: 'Low',
                        status: 'Tersedia',
                        assigned: 'Linda Chen (Finance)',
                        storage: 'Gudang Utama Lt. 1',
                        image: 'https://images.unsplash.com/photo-1586075010923-2dd4570fb338?q=80&w=600&auto=format&fit=crop'
                    },
                    {
                        id: 6,
                        name: 'FlexiSpot E7 Pro Dual-Motor Standing Desk',
                        sku: 'OFC-DK-7711',
                        supplier: 'Theta Office',
                        category: 'Furniture',
                        cost: 6800000,
                        formattedCost: 'Rp 6.800.000',
                        stock: 20,
                        formattedTotal: 'Rp 136.000.000',
                        demand: 'High',
                        status: 'Tersedia',
                        assigned: 'Budi Santoso (Operations)',
                        storage: 'Ruang Direksi',
                        image: 'https://images.unsplash.com/photo-1595515106969-1ce29566ff1c?q=80&w=600&auto=format&fit=crop'
                    },
                    {
                        id: 7,
                        name: 'Fujitsu ScanSnap iX1600 Document Scanner',
                        sku: 'OFC-SC-5501',
                        supplier: 'Junt Corp',
                        category: 'Elektronik',
                        cost: 9300000,
                        formattedCost: 'Rp 9.300.000',
                        stock: 10,
                        formattedTotal: 'Rp 93.000.000',
                        demand: 'Normal',
                        status: 'Tersedia',
                        assigned: 'Dewi Rahma (Legal)',
                        storage: 'Gudang Utama Lt. 1',
                        image: 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=600&auto=format&fit=crop'
                    }
                ],

                selectedItem: null,

                init() {
                    this.selectedItem = this.items[0];
                },

                get filteredItems() {
                    return this.items.filter(item => {
                        const matchesSearch = this.searchQuery === '' || 
                            item.name.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                            item.sku.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                            item.supplier.toLowerCase().includes(this.searchQuery.toLowerCase());
                        
                        const matchesCategory = this.categoryFilter === 'all' || item.category === this.categoryFilter;
                        const matchesSupplier = this.supplierFilter === 'all' || item.supplier === this.supplierFilter;
                        const matchesStorage = this.storageFilter === 'all' || item.storage === this.storageFilter;

                        return matchesSearch && matchesCategory && matchesSupplier && matchesStorage;
                    });
                },

                selectItem(item) {
                    this.selectedItem = item;
                },

                openAddModal() {
                    this.isAddModalOpen = true;
                },

                openDetailModal() {
                    this.isDetailModalOpen = true;
                },

                openLogisticsModal() {
                    alert("Distribusi alat ke 5 kantor cabang aktif: 42 unit di Surabaya, 18 unit di Bali, 25 unit di Bandung, 30 unit di Medan, 134 unit di Jakarta HQ.");
                },

                focusSearch() {
                    this.$refs.searchInput.focus();
                },

                resetFilters() {
                    this.searchQuery = '';
                    this.categoryFilter = 'all';
                    this.supplierFilter = 'all';
                    this.storageFilter = 'all';
                },

                scrollToTable() {
                    document.getElementById('productTableSection').scrollIntoView({ behavior: 'smooth' });
                },

                formatCurrency(num) {
                    return 'Rp ' + Number(num).toLocaleString('id-ID');
                },

                saveNewItem() {
                    const costNum = parseInt(this.newItem.cost) || 0;
                    const stockNum = parseInt(this.newItem.stock) || 0;
                    const totalNum = costNum * stockNum;

                    const item = {
                        id: Date.now(),
                        name: this.newItem.name,
                        sku: 'OFC-NEW-' + Math.floor(1000 + Math.random() * 9000),
                        supplier: this.newItem.supplier || 'Vendor Utama',
                        category: this.newItem.category,
                        cost: costNum,
                        formattedCost: this.formatCurrency(costNum),
                        stock: stockNum,
                        formattedTotal: this.formatCurrency(totalNum),
                        demand: 'High',
                        status: 'Tersedia',
                        assigned: 'Kayla Artalita (Admin Ops)',
                        storage: this.newItem.storage,
                        image: 'https://images.unsplash.com/photo-1612815154858-60aa4c59eaa6?q=80&w=600&auto=format&fit=crop'
                    };

                    this.items.unshift(item);
                    this.selectedItem = item;
                    this.isAddModalOpen = false;

                    // Reset form
                    this.newItem = {
                        name: '',
                        category: 'Elektronik',
                        supplier: '',
                        cost: '',
                        stock: '',
                        storage: 'Gudang Utama Lt. 1'
                    };
                },

                exportCSV() {
                    let csvContent = "data:text/csv;charset=utf-8,ID,SKU,Nama Alat,Kategori,Supplier,Harga Satuan,Stok,Total Nilai\n";
                    this.filteredItems.forEach(i => {
                        csvContent += `${i.id},${i.sku},"${i.name}",${i.category},${i.supplier},${i.cost},${i.stock},${i.cost * i.stock}\n`;
                    });
                    const encodedUri = encodeURI(csvContent);
                    const link = document.createElement("a");
                    link.setAttribute("href", encodedUri);
                    link.setAttribute("download", "Management_Alat_Kantor.csv");
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            }
        }
    </script>
</body>
</html>
