{{-- Halaman form masuk (Login) untuk Admin/Guru dan Siswa --}}
@extends('layouts.guest')

@section('title', 'Masuk ke PETIK')

@section('content')
<section class="py-12 sm:py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto rounded-2xl border border-stone-200 bg-white overflow-hidden grid grid-cols-1 md:grid-cols-12">
        {{-- Left Visual Panel --}}
        <div class="hidden md:flex md:col-span-5 relative bg-[#1F451A] text-white flex-col justify-between p-7">
            <img
                src="{{ asset('images/hero-botanical.jpg') }}"
                alt="Suasana rumah kaca PETIK"
                width="600"
                height="800"
                class="absolute inset-0 w-full h-full object-cover opacity-35"
            >
            <div class="relative z-10 flex items-center gap-2.5">
                <img src="{{ asset('images/logo-petik.png') }}" alt="Logo PETIK" width="32" height="32" class="w-8 h-8 object-contain bg-white rounded-lg p-1">
                <span class="font-bold text-base tracking-tight">PETIK</span>
            </div>

            <div class="relative z-10">
                <h2 class="text-xl font-bold leading-snug">
                    Pantau jadwal siram dan pertumbuhan tanaman praktik sekolah.
                </h2>
                <p class="mt-2 text-xs text-white/85 leading-relaxed">
                    Masuk menggunakan akun siswa atau guru pembimbing untuk mengakses dashboard monitoring.
                </p>
            </div>
        </div>

        {{-- Kolom kanan: formulir login email dan kata sandi --}}
        <div class="md:col-span-7 p-6 sm:p-10">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-[#1E241E]">Masuk ke Akun</h1>
                <p class="mt-1 text-sm text-stone-600">
                    Belum punya akun siswa?
                    <a href="{{ route('register') }}" class="font-semibold text-[#1F451A] hover:text-[#4C8220] underline underline-offset-4">
                        Daftar di sini
                    </a>
                </p>
            </div>

            {{-- Tampilkan pesan status setelah logout berhasil --}}
            @if (session('status'))
                <div role="status" class="mb-5 p-3.5 rounded-lg bg-[#F2F5EE] border border-[#5B9A28] text-sm text-[#1F451A] font-medium">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-5 p-3.5 rounded-lg bg-red-50 border border-red-200 text-xs text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Form kirim kredensial ke route login.perform --}}
            <form action="{{ route('login.perform') }}" method="POST" id="login-form" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-stone-700 mb-1.5">
                        Email
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="nama@smkwikrama.sch.id"
                        class="w-full min-h-[44px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E] placeholder:text-stone-400"
                    >
                    @error('email')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-stone-700 mb-1.5">
                        Kata Sandi
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="w-full min-h-[44px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E] placeholder:text-stone-400"
                    >
                    @error('password')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        value="1"
                        class="w-4 h-4 rounded border-stone-300 text-[#1F451A]"
                    >
                    <label for="remember" class="text-xs text-stone-600">
                        Ingat sesi masuk saya
                    </label>
                </div>

                <button
                    type="submit"
                    id="login-submit-btn"
                    class="w-full min-h-[44px] px-5 py-2.5 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold transition-colors"
                >
                    Masuk
                </button>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const loginForm = document.getElementById('login-form');
    const loginBtn = document.getElementById('login-submit-btn');
    if (loginForm && loginBtn) {
        loginForm.addEventListener('submit', () => {
            loginBtn.disabled = true;
            loginBtn.textContent = 'Memproses...';
        });
    }
</script>
@endpush
