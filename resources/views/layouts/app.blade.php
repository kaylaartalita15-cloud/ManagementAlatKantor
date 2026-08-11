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
<body class="h-full bg-[#08090e] text-slate-100 antialiased selection:bg-orange-500 selection:text-white relative overflow-x-hidden">

    <div class="relative z-10 min-h-screen p-3 md:p-6 lg:p-8 flex flex-col justify-center items-center">
        <div class="w-full max-w-[1550px] bg-[#0d0f18]/90 backdrop-blur-2xl rounded-3xl border border-white/10 shadow-2xl overflow-hidden flex flex-col min-h-[920px]">
            <div class="flex flex-1 overflow-hidden">

                <!-- LEFT SIDEBAR -->
                <aside class="w-20 lg:w-24 bg-[#0a0b12]/80 border-r border-white/5 flex flex-col items-center justify-between py-6 z-20 shrink-0">
                    <div class="flex flex-col items-center gap-2 group cursor-pointer">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-orange-600 via-amber-500 to-orange-400 flex items-center justify-center shadow-lg shadow-orange-500/20">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Navigation Vertical Buttons -->
                    <nav class="flex flex-col items-center gap-3 my-auto">
                        <a href="{{ route('dashboard') }}" class="w-12 h-12 rounded-2xl {{ request()->routeIs('dashboard') ? 'bg-[#1d2232] border border-orange-500/40 text-orange-400 shadow-lg shadow-orange-500/10' : 'hover:bg-slate-800/60 text-slate-400 hover:text-slate-200' }} flex items-center justify-center transition-all relative" title="Dashboard Utama">
                            @if(request()->routeIs('dashboard'))
                                <span class="absolute right-0 top-1/2 -translate-y-1/2 w-1.5 h-6 bg-orange-500 rounded-l-full"></span>
                            @endif
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        </a>

                        <a href="{{ route('equipment.index') }}" class="w-12 h-12 rounded-2xl {{ request()->routeIs('equipment.*') ? 'bg-[#1d2232] border border-orange-500/40 text-orange-400' : 'hover:bg-slate-800/60 text-slate-400 hover:text-slate-200' }} flex items-center justify-center transition-all" title="Kelola Peralatan">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </a>

                        <a href="{{ route('categories.index') }}" class="w-12 h-12 rounded-2xl {{ request()->routeIs('categories.*') ? 'bg-[#1d2232] border border-orange-500/40 text-orange-400' : 'hover:bg-slate-800/60 text-slate-400 hover:text-slate-200' }} flex items-center justify-center transition-all" title="Kelola Kategori">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </a>

                        <a href="{{ route('employees.index') }}" class="w-12 h-12 rounded-2xl {{ request()->routeIs('employees.*') ? 'bg-[#1d2232] border border-orange-500/40 text-orange-400' : 'hover:bg-slate-800/60 text-slate-400 hover:text-slate-200' }} flex items-center justify-center transition-all" title="Kelola Pegawai">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        </a>

                        <a href="{{ route('loans.index') }}" class="w-12 h-12 rounded-2xl {{ request()->routeIs('loans.*') ? 'bg-[#1d2232] border border-orange-500/40 text-orange-400' : 'hover:bg-slate-800/60 text-slate-400 hover:text-slate-200' }} flex items-center justify-center transition-all" title="Kelola Peminjaman">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </a>

                        <a href="{{ route('loans.history') }}" class="w-12 h-12 rounded-2xl {{ request()->routeIs('loans.history') ? 'bg-[#1d2232] border border-orange-500/40 text-orange-400' : 'hover:bg-slate-800/60 text-slate-400 hover:text-slate-200' }} flex items-center justify-center transition-all" title="Riwayat Peminjaman">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        </a>
                    </nav>

                    <!-- Bottom Profile & Logout -->
                    <div class="flex flex-col items-center gap-3">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-10 h-10 rounded-xl hover:bg-red-500/20 text-slate-400 hover:text-red-400 flex items-center justify-center transition-all" title="Logout">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </form>
                        <div class="relative group cursor-pointer">
                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=200&auto=format&fit=crop" alt="Admin" class="w-11 h-11 rounded-2xl object-cover ring-2 ring-orange-500/40 shadow-md">
                            <span class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-500 border-2 border-[#0a0b12] rounded-full"></span>
                        </div>
                    </div>
                </aside>

                <!-- MAIN WORKSPACE CONTENT -->
                <main class="flex-1 flex flex-col overflow-y-auto p-4 md:p-6 lg:p-8 space-y-6">
                    @yield('content')
                </main>

            </div>
        </div>
    </div>
        <!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Notifikasi Sukses dari Session Laravel
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                background: '#141824',
                color: '#fff',
                confirmButtonColor: '#f97316'
            });
        @endif

        // Konfirmasi Hapus dengan SweetAlert
        const deleteButtons = document.querySelectorAll('.btn-delete');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                const form = this.closest('form');

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    background: '#141824',
                    color: '#fff',
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#334155',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
</body>
</html>