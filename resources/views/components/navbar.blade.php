{{-- Komponen Navbar halaman publik (menyesuaikan tampilan tamu vs pengguna yang sudah login) --}}
<header id="navbar" class="sticky top-0 inset-x-0 z-40 bg-white border-b border-stone-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-[#1F451A] font-bold text-lg tracking-tight">
                <img src="{{ asset('images/logo-petik.png') }}" alt="Logo PETIK" width="36" height="36" class="w-9 h-9 object-contain">
                <span>PETIK</span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-7 text-sm font-medium text-stone-700">
                <a href="{{ route('home') }}#tentang" class="hover:text-[#1F451A] py-2">Tentang</a>
                <a href="{{ route('home') }}#fitur" class="hover:text-[#1F451A] py-2">Layanan Sistem</a>
                <a href="{{ route('home') }}#katalog" class="hover:text-[#1F451A] py-2">Varietas</a>
                <a href="{{ route('home') }}#komentar" class="hover:text-[#1F451A] py-2">Komentar</a>
            </nav>

            {{-- Tombol kanan navbar: tampilkan Dashboard + profil + Keluar jika @auth, atau Masuk + Daftar jika tamu --}}
            <div class="hidden md:flex items-center gap-3 shrink-0">
                @auth
                    @php
                        // Ambil 2 huruf pertama nama pengguna untuk lingkaran profil
                        $initials = strtoupper(mb_substr(trim(auth()->user()->name), 0, 2));
                    @endphp
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="px-3.5 py-1.5 rounded-lg bg-[#F2F5EE] hover:bg-[#E6EFE0] text-xs font-semibold text-[#1F451A] transition-colors">
                        Dashboard
                    </a>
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
                        <button type="submit" class="min-h-[36px] px-3.5 py-1.5 rounded-lg border border-stone-200 bg-white hover:bg-red-50 hover:text-red-700 hover:border-red-200 text-stone-700 text-xs font-semibold transition-colors">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-[#1F451A] hover:text-[#4C8220]">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2.5 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold transition-colors">
                        Daftar
                    </a>
                @endauth
            </div>

            <button
                type="button"
                id="mobile-menu-btn"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="mobile-menu"
                class="md:hidden min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-lg text-stone-700 hover:bg-stone-100"
            >
                <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden border-t border-stone-200 bg-white">
        <nav aria-label="Navigasi seluler" class="px-4 py-3 space-y-1 text-sm font-medium text-stone-700">
            <a href="{{ route('home') }}#tentang" class="block py-2.5 px-2 rounded-md hover:bg-stone-50 hover:text-[#1F451A]">Tentang</a>
            <a href="{{ route('home') }}#fitur" class="block py-2.5 px-2 rounded-md hover:bg-stone-50 hover:text-[#1F451A]">Layanan Sistem</a>
            <a href="{{ route('home') }}#katalog" class="block py-2.5 px-2 rounded-md hover:bg-stone-50 hover:text-[#1F451A]">Varietas</a>
            <a href="{{ route('home') }}#komentar" class="block py-2.5 px-2 rounded-md hover:bg-stone-50 hover:text-[#1F451A]">Komentar</a>

            <div class="pt-3 mt-2 border-t border-stone-200 flex items-center gap-3">
                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="flex-1 text-center py-2.5 rounded-lg bg-[#1F451A] text-white font-semibold">
                        Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full py-2.5 rounded-lg border border-stone-300 text-stone-800 font-semibold">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 rounded-lg border border-stone-300 text-[#1F451A] font-semibold">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 rounded-lg bg-[#1F451A] text-white font-semibold">Daftar</a>
                @endauth
            </div>
        </nav>
    </div>
</header>
