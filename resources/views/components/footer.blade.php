{{-- Komponen footer bersama untuk halaman publik dan autentikasi --}}
<footer class="border-t border-stone-200 bg-white text-stone-600">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-8">
            <div class="max-w-md">
                <div class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo-petik.png') }}" alt="Logo PETIK" width="32" height="32" class="w-8 h-8 object-contain">
                    <p class="text-base font-bold text-[#1F451A]">PETIK</p>
                </div>
                <p class="mt-2 text-sm leading-relaxed text-stone-600">
                    Sistem Informasi Analisis dan Monitoring Budidaya Tanaman Sekolah untuk siswa dan guru pembimbing di SMK Wikrama Bogor.
                </p>
                <p class="mt-2 text-xs font-medium text-[#4C8220]">
                    Tanam lebih berencana, panen lebih tepat waktu.
                </p>
            </div>

            <div class="flex flex-wrap gap-10 text-sm">
                <div>
                    <p class="font-semibold text-stone-900 mb-2.5">Halaman</p>
                    <ul class="space-y-2">
                        <li><a href="#tentang" class="hover:text-[#1F451A]">Tentang PETIK</a></li>
                        <li><a href="#fitur" class="hover:text-[#1F451A]">Layanan Sistem</a></li>
                        <li><a href="#katalog" class="hover:text-[#1F451A]">Varietas Tanaman</a></li>
                        <li><a href="#komentar" class="hover:text-[#1F451A]">Komentar Pengunjung</a></li>
                    </ul>
                </div>
                <div>
                    <p class="font-semibold text-stone-900 mb-2.5">Konteks Projek</p>
                    <ul class="space-y-2 text-stone-600">
                        <li>PPLG XI, SMK Wikrama Bogor</li>
                        <li>SAS Ganjil 2026/2027</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-stone-200 text-xs text-stone-500 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <p>&copy; {{ date('Y') }} PETIK, SMK Wikrama Bogor.</p>
            <p>Phase 1: Migrasi 10 Tabel &amp; Autentikasi Multi-Role.</p>
        </div>
    </div>
</footer>
