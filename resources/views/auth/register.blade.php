{{-- Halaman pendaftaran akun baru (otomatis terdaftar sebagai Siswa / role user) --}}
@extends('layouts.guest')

@section('title', 'Daftar Akun Siswa PETIK')

@section('content')
<section class="py-12 sm:py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto rounded-2xl border border-stone-200 bg-white overflow-hidden grid grid-cols-1 md:grid-cols-12">
        {{-- Left Visual Panel --}}
        <div class="hidden md:flex md:col-span-5 relative bg-[#1F451A] text-white flex-col justify-between p-7">
            <img
                src="{{ asset('images/about-garden.jpg') }}"
                alt="Kegiatan budidaya siswa di sekolah"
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
                    Mulai catat perjalanan budidaya tanaman praktik Anda.
                </h2>
                <p class="mt-2 text-xs text-white/85 leading-relaxed">
                    Akun baru otomatis terdaftar sebagai Siswa untuk mengelola pot tanaman, pengingat siram, dan jurnal tumbuh.
                </p>
            </div>
        </div>

        {{-- Kolom kanan: formulir pendaftaran akun siswa --}}
        <div class="md:col-span-7 p-6 sm:p-10">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-[#1E241E]">Daftar Akun Siswa</h1>
                <p class="mt-1 text-sm text-stone-600">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-[#1F451A] hover:text-[#4C8220] underline underline-offset-4">
                        Masuk di sini
                    </a>
                </p>
            </div>

            @if ($errors->any())
                <div role="alert" class="mb-5 p-3.5 rounded-lg bg-red-50 border border-red-200 text-xs text-red-800">
                    Mohon periksa kembali data pendaftaran Anda.
                </div>
            @endif

            {{-- Form pendaftaran dikirim ke AuthController@register --}}
            <form action="{{ route('register.perform') }}" method="POST" id="register-form" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-semibold text-stone-700 mb-1.5">
                        Nama Lengkap
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        minlength="3"
                        maxlength="255"
                        autocomplete="name"
                        placeholder="Contoh: Raka Pratama"
                        class="w-full min-h-[44px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E] placeholder:text-stone-400"
                    >
                    @error('name')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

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
                        Kata Sandi (minimal 8 karakter)
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="w-full min-h-[44px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E] placeholder:text-stone-400"
                    >
                    @error('password')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-stone-700 mb-1.5">
                        Konfirmasi Kata Sandi
                    </label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Ulangi kata sandi"
                        class="w-full min-h-[44px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E] placeholder:text-stone-400"
                    >
                </div>

                <button
                    type="submit"
                    id="register-submit-btn"
                    class="w-full min-h-[44px] px-5 py-2.5 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold transition-colors"
                >
                    Buat Akun
                </button>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const regForm = document.getElementById('register-form');
    const regBtn = document.getElementById('register-submit-btn');
    if (regForm && regBtn) {
        regForm.addEventListener('submit', () => {
            regBtn.disabled = true;
            regBtn.textContent = 'Mendaftarkan...';
        });
    }
</script>
@endpush
