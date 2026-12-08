<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin PETIK')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-petik.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    <style>
        body {
            background-color: #FAFAF8;
            color: #1E241E;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
        a[href], button:not(:disabled), select, label[for] {
            cursor: pointer;
        }
        button:disabled {
            cursor: not-allowed;
        }
        :focus-visible {
            outline: 2px solid #1F451A;
            outline-offset: 2px;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-[#FAFAF8] text-[#1E241E] antialiased">

    {{-- Header / Navbar atas khusus Admin --}}
    <header class="sticky top-0 z-40 bg-white border-b border-stone-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <a href="{{ route('home') }}" title="Ke Halaman Utama" class="flex items-center gap-2.5 text-[#1F451A] font-bold text-lg tracking-tight shrink-0">
                    <img src="{{ asset('images/logo-petik.png') }}" alt="Logo PETIK" width="32" height="32" class="w-8 h-8 object-contain">
                    <span>PETIK Admin</span>
                </a>

                {{-- Menu navigasi utama Admin (hanya tampil di layar desktop) --}}
                <nav aria-label="Navigasi admin" class="hidden md:flex items-center gap-1.5 text-sm font-medium">
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#F2F5EE] text-[#1F451A] font-semibold' : 'text-stone-600 hover:text-[#1F451A] hover:bg-stone-50' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-[#F2F5EE] text-[#1F451A] font-semibold' : 'text-stone-600 hover:text-[#1F451A] hover:bg-stone-50' }}">
                        Kategori Tanaman
                    </a>
                    <a href="{{ route('admin.plants.index') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap transition-colors {{ request()->routeIs('admin.plants.*') ? 'bg-[#F2F5EE] text-[#1F451A] font-semibold' : 'text-stone-600 hover:text-[#1F451A] hover:bg-stone-50' }}">
                        Varietas Tanaman
                    </a>
                    <a href="{{ route('admin.supplies.index') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap transition-colors {{ request()->routeIs('admin.supplies.*') ? 'bg-[#F2F5EE] text-[#1F451A] font-semibold' : 'text-stone-600 hover:text-[#1F451A] hover:bg-stone-50' }}">
                        Inventaris Bahan
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-[#F2F5EE] text-[#1F451A] font-semibold' : 'text-stone-600 hover:text-[#1F451A] hover:bg-stone-50' }}">
                        Laporan &amp; Export
                    </a>
                </nav>

                {{-- Ambil 2 huruf pertama dari nama pengguna yang sedang login, lalu ubah ke huruf kapital --}}
                @php
                    // trim() menghapus spasi berlebih, mb_substr(..., 0, 2) mengambil 2 huruf depan, strtoupper() mengubah ke huruf besar
                    $initials = strtoupper(mb_substr(trim(auth()->user()->name), 0, 2));
                @endphp

                <div class="hidden md:flex items-center gap-3 shrink-0">
                    {{-- Lingkaran profil bulat (rounded-full) berisi 2 huruf inisial nama tanpa teks nama di sampingnya --}}
                    <span
                        title="{{ auth()->user()->name }}"
                        aria-label="Profil {{ auth()->user()->name }}"
                        class="w-9 h-9 rounded-full bg-[#1F451A] text-white text-xs font-bold flex items-center justify-center shrink-0"
                    >
                        {{ $initials }}
                    </span>
                    <span class="h-5 w-px bg-stone-200" aria-hidden="true"></span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="min-h-[36px] px-3.5 py-1.5 rounded-lg border border-stone-200 bg-white hover:bg-red-50 hover:text-red-700 hover:border-red-200 text-xs font-semibold text-stone-700 transition-colors">
                            Keluar
                        </button>
                    </form>
                </div>

                <button
                    type="button"
                    id="admin-mobile-btn"
                    aria-label="Buka menu admin"
                    aria-expanded="false"
                    aria-controls="admin-mobile-menu"
                    class="md:hidden min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-lg text-stone-700 hover:bg-stone-100"
                >
                    <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Menu dropdown khusus tampilan mobile --}}
        <div id="admin-mobile-menu" class="hidden md:hidden border-t border-stone-200 bg-white">
            <nav aria-label="Navigasi admin seluler" class="px-4 py-3 space-y-1 text-sm font-medium">
                <a href="{{ route('admin.dashboard') }}" class="block py-2 px-2 rounded-md hover:bg-stone-50 text-stone-700">Dashboard</a>
                <a href="{{ route('admin.categories.index') }}" class="block py-2 px-2 rounded-md hover:bg-stone-50 text-stone-700">Kategori Tanaman</a>
                <a href="{{ route('admin.plants.index') }}" class="block py-2 px-2 rounded-md hover:bg-stone-50 text-stone-700">Varietas Tanaman</a>
                <a href="{{ route('admin.supplies.index') }}" class="block py-2 px-2 rounded-md hover:bg-stone-50 text-stone-700">Inventaris Bahan</a>
                <a href="{{ route('admin.reports.index') }}" class="block py-2 px-2 rounded-md hover:bg-stone-50 text-stone-700">Laporan &amp; Export</a>
                <form action="{{ route('logout') }}" method="POST" class="pt-2 border-t border-stone-200">
                    @csrf
                    <button type="submit" class="w-full text-left py-2 px-2 text-red-700 font-semibold">Keluar</button>
                </form>
            </nav>
        </div>
    </header>

    {{-- Area konten utama halaman Admin (diisi oleh masing-masing view @section('content')) --}}
    <main class="flex-1 py-8 sm:py-10 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            @yield('content')
        </div>
    </main>

    <script>
        const adminMobileBtn = document.getElementById('admin-mobile-btn');
        const adminMobileMenu = document.getElementById('admin-mobile-menu');
        if (adminMobileBtn && adminMobileMenu) {
            adminMobileBtn.addEventListener('click', () => {
                const isHidden = adminMobileMenu.classList.toggle('hidden');
                adminMobileBtn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
