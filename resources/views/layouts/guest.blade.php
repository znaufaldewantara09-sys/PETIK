{{-- Layout utama untuk halaman publik (Landing Page, Login, dan Register) --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PETIK: Sistem Monitoring Budidaya Tanaman Sekolah')</title>
    <meta name="description" content="Sistem Informasi Analisis dan Monitoring Budidaya Tanaman Sekolah (PETIK), SMK Wikrama Bogor.">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-petik.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Gunakan aset Vite jika sudah di-build, atau fallback ke Tailwind CDN saat development --}}
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <style type="text/tailwindcss">
            @theme {
                --font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            }
        </style>
    @endif

    <style>
        html {
            scroll-behavior: smooth;
        }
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
        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
            *, *::before, *::after {
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="bg-[#FAFAF8] text-[#1E241E] antialiased selection:bg-[#5B9A28] selection:text-white">

    {{-- Panggil komponen navbar publik --}}
    @include('components.navbar')

    {{-- Konten halaman yang meng-extend layout guest --}}
    <main>
        @yield('content')
    </main>

    {{-- Panggil komponen footer publik --}}
    @include('components.footer')

    @stack('scripts')
</body>
</html>
