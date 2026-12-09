{{-- Halaman Utama (Landing Page) PETIK beserta fitur komentar publik --}}
@extends('layouts.guest')

@section('title', 'PETIK: Sistem Monitoring Budidaya Tanaman Sekolah')

@section('content')
    {{-- HERO: Split editorial layout --}}
    <section id="beranda" class="bg-white border-b border-stone-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-6">
                    <p class="text-sm font-semibold text-[#4C8220] mb-3">
                        SMK Wikrama Bogor, Projek PPLG XI
                    </p>
                    <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-bold leading-[1.18] tracking-tight text-[#1E241E]">
                        Tanam lebih berencana, panen lebih tepat waktu.
                    </h1>
                    <p class="mt-4 text-base text-stone-600 leading-relaxed max-w-xl">
                        PETIK membantu siswa dan guru pembimbing mencatat budidaya tanaman sekolah secara teratur: jadwal
                        penyiraman otomatis, pemakaian bahan inventaris, catatan pertumbuhan, hingga evaluasi hasil panen.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a href="#katalog"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold transition-colors">
                            Telusuri Varietas
                        </a>
                        <a href="#komentar"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-stone-800 text-sm font-semibold transition-colors">
                            Tulis Komentar
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <figure class="rounded-2xl overflow-hidden border border-stone-200 bg-stone-100">
                        <img src="{{ asset('images/hero-botanical.jpg') }}" alt="Suasana rumah kaca budidaya tanaman hijau"
                            width="800" height="520" fetchpriority="high"
                            class="w-full h-[280px] sm:h-[360px] object-cover">
                    </figure>
                    <p class="mt-2.5 text-xs text-stone-500">
                        Referensi visual area praktik budidaya tanaman sekolah.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- TENTANG: Editorial two-column layout --}}
    <section id="tentang" class="bg-[#FAFAF8] py-14 sm:py-18 border-b border-stone-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-5 order-2 lg:order-1">
                    <div class="rounded-xl overflow-hidden border border-stone-200 bg-stone-100">
                        <img src="{{ asset('images/about-garden.jpg') }}"
                            alt="Kegiatan merawat tanaman pot di kebun sekolah" width="720" height="480"
                            class="w-full h-[260px] sm:h-[320px] object-cover">
                    </div>
                </div>

                <div class="lg:col-span-7 order-1 lg:order-2">
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#1E241E] tracking-tight">
                        Mengapa pencatatan budidaya perlu dibuat terstruktur
                    </h2>
                    <p class="mt-4 text-sm sm:text-base text-stone-600 leading-relaxed">
                        Dalam praktik mata pelajaran Biologi, IPAS, maupun Kewirausahaan, tanaman siswa sering layu bukan
                        karena kurang niat, melainkan karena jadwal penyiraman terlewat saat akhir pekan atau takaran pupuk
                        tidak tercatat.
                    </p>
                    <p class="mt-3 text-sm sm:text-base text-stone-600 leading-relaxed">
                        PETIK menyatukan data varietas rujukan, pengingat siram, log perawatan dengan pemakaian stok bahan
                        sekolah, serta grafik pertumbuhan mingguan agar guru dapat memantau perkembangan tiap pot secara
                        objektif.
                    </p>

                    <dl class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 pt-5 border-t border-stone-200">
                        <div>
                            <dt class="text-sm font-semibold text-[#1F451A]">Alur Siswa</dt>
                            <dd class="mt-1 text-sm text-stone-600">Pilih varietas, catat perawatan harian, pantau tinggi
                                tanaman, dan unduh jurnal PDF.</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-[#1F451A]">Alur Guru (Admin)</dt>
                            <dd class="mt-1 text-sm text-stone-600">Kelola data master kategori, varietas, stok bahan kebun,
                                serta ekspor rekap Excel.</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- LAYANAN SISTEM: Interactive accordion list --}}
    <section id="fitur" class="bg-white py-14 sm:py-18 border-b border-stone-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10">
                <h2 class="text-2xl sm:text-3xl font-bold text-[#1E241E] tracking-tight">
                    Fitur utama yang dirancang dalam sistem
                </h2>
                <p class="mt-2.5 text-sm sm:text-base text-stone-600">
                    Pilih salah satu modul di bawah untuk membaca cara kerja dan perannya dalam siklus tanam.
                </p>
            </div>

            @php
                $features = [
                    [
                        'title' => '1. Penjadwalan Siram & Pengingat Otomatis',
                        'summary' =>
                            'Ketika siswa mendaftarkan tanaman baru, sistem menghitung tanggal siram perdana (tanggal tanam + interval siram) serta estimasi tanggal panen, lalu membuat antrean pengingat.',
                    ],
                    [
                        'title' => '2. Catatan Perawatan & Pemakaian Bahan Sekolah',
                        'summary' =>
                            'Setiap konfirmasi perawatan (Siram, Pupuk, Semprot, Pangkas, Ganti Media) dapat disertai foto dan pilihan bahan inventaris. Stok bahan otomatis berkurang dan dibatalkan jika stok kurang.',
                    ],
                    [
                        'title' => '3. Jurnal Pertumbuhan Fisik & Grafik Chart.js',
                        'summary' =>
                            'Pengukuran tinggi tanaman (cm), jumlah daun, fase tumbuh, dan kondisi kesehatan dicatat berkala untuk digambarkan menjadi kurva pertumbuhan.',
                    ],
                    [
                        'title' => '4. Realisasi Panen, Evaluasi Akurasi & QR Code Pot',
                        'summary' =>
                            'Saat panen, sistem membandingkan tanggal panen aktual dengan estimasi awal (Tepat Waktu, Lebih Cepat, atau Terlambat) dan menyediakan label QR Code untuk pot fisik.',
                    ],
                    [
                        'title' => '5. Rekap Laporan PDF & Spreadsheet Excel',
                        'summary' =>
                            'Siswa dapat mencetak jurnal budidaya pribadi dalam format PDF, sementara guru dapat mengunduh rekapitulasi seluruh siswa dalam format Excel (.xlsx).',
                    ],
                ];
            @endphp

            <div class="divide-y divide-stone-200 border border-stone-200 rounded-xl bg-white overflow-hidden"
                id="feature-accordion">
                @foreach ($features as $idx => $feature)
                    @php $isOpen = $idx === 0; @endphp
                    <div class="feature-item">
                        <button type="button" onclick="toggleFeature(this)"
                            aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                            class="w-full flex items-center justify-between gap-4 px-5 py-4 text-left text-sm sm:text-base font-semibold transition-colors {{ $isOpen ? 'bg-[#F2F5EE] text-[#1F451A]' : 'bg-white text-[#1E241E] hover:bg-stone-50' }}">
                            <span>{{ $feature['title'] }}</span>
                            <span class="feature-toggle-label text-xs font-medium text-stone-500 shrink-0">
                                {{ $isOpen ? 'Tutup' : 'Buka' }}
                            </span>
                        </button>
                        <div
                            class="feature-panel px-5 pb-4 pt-1 text-sm text-stone-600 leading-relaxed bg-[#F2F5EE] {{ $isOpen ? '' : 'hidden' }}">
                            {{ $feature['summary'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- KATALOG VARIETAS RUJUKAN --}}
    <section id="katalog" class="bg-[#FAFAF8] py-14 sm:py-18 border-b border-stone-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#1E241E] tracking-tight">
                        Contoh Varietas Tanaman Rujukan
                    </h2>
                    <p class="mt-2 text-sm text-stone-600">
                        Data contoh varietas yang menjadi acuan interval siram dan perkiraan hari panen.
                    </p>
                </div>

                {{-- Tombol filter kategori tanaman (tanpa inline style agar class aktif/non-aktif dari JavaScript bekerja normal) --}}
                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter kategori tanaman">

                    <button type="button" onclick="filterPlants('all', this)" aria-pressed="true"
                        class="filter-btn min-h-[40px] px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-[#1F451A] bg-[#1F451A] text-white transition-all duration-200">
                        Semua
                    </button>

                    <button type="button" onclick="filterPlants('daun', this)" aria-pressed="false"
                        class="filter-btn min-h-[40px] px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-stone-300 bg-white text-stone-700 hover:bg-stone-50 transition-all duration-200">
                        Sayuran Daun
                    </button>

                    <button type="button" onclick="filterPlants('buah', this)" aria-pressed="false"
                        class="filter-btn min-h-[40px] px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-stone-300 bg-white text-stone-700 hover:bg-stone-50 transition-all duration-200">
                        Sayuran Buah
                    </button>

                    <button type="button" onclick="filterPlants('hias', this)" aria-pressed="false"
                        class="filter-btn min-h-[40px] px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-stone-300 bg-white text-stone-700 hover:bg-stone-50 transition-all duration-200">
                        Tanaman Hias
                    </button>

                </div>
            </div>

            @php
                $plants = [
                    [
                        'name' => 'Kangkung Darat',
                        'category' => 'Sayuran Daun',
                        'filter' => 'daun',
                        'difficulty' => 'Mudah',
                        'harvest_days' => '25 hari',
                        'water_interval' => 'Setiap 1 hari',
                        'light' => 'Sinar matahari penuh (6 sampai 8 jam)',
                        'temp' => '24 sampai 32 C',
                        'image' => 'images/plant-leafy.jpg',
                        'notes' =>
                            'Cocok untuk polybag atau hidroponik sederhana. Jaga media tanam tetap lembap tetapi tidak tergenang.',
                    ],
                    [
                        'name' => 'Tomat Cherry',
                        'category' => 'Sayuran Buah',
                        'filter' => 'buah',
                        'difficulty' => 'Sedang',
                        'harvest_days' => '65 hari',
                        'water_interval' => 'Setiap 2 hari',
                        'light' => 'Sinar matahari penuh',
                        'temp' => '20 sampai 28 C',
                        'image' => 'images/plant-tomato.jpg',
                        'notes' => 'Memerlukan ajir atau penyangga batang saat memasuki fase berbunga dan pembuahan.',
                    ],
                    [
                        'name' => 'Monstera Deliciosa',
                        'category' => 'Tanaman Hias',
                        'filter' => 'hias',
                        'difficulty' => 'Mudah',
                        'harvest_days' => 'Pemantauan daun',
                        'water_interval' => 'Setiap 3 hari',
                        'light' => 'Cahaya tidak langsung / teduh parsial',
                        'temp' => '20 sampai 30 C',
                        'image' => 'images/plant-ornamental.jpg',
                        'notes' =>
                            'Cocok untuk area koridor kelas. Siram saat lapisan atas media tanam mulai mengering.',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6" id="plant-grid">
                @foreach ($plants as $plant)
                    <article class="plant-card flex flex-col rounded-xl border border-stone-200 bg-white overflow-hidden"
                        data-category="{{ $plant['filter'] }}">
                        <div class="bg-stone-100">
                            <img src="{{ asset($plant['image']) }}" alt="{{ $plant['name'] }}" width="480"
                                height="300" class="w-full h-52 object-cover">
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="font-medium text-[#4C8220]">{{ $plant['category'] }}</span>
                                    <span
                                        class="px-2 py-0.5 rounded-md bg-stone-100 text-stone-700 font-medium">{{ $plant['difficulty'] }}</span>
                                </div>

                                <h3 class="mt-2 text-lg font-bold text-[#1E241E]">{{ $plant['name'] }}</h3>

                                <dl class="mt-3 space-y-1.5 text-xs text-stone-600">
                                    <div class="flex justify-between">
                                        <dt>Interval Siram</dt>
                                        <dd class="font-semibold text-stone-800">{{ $plant['water_interval'] }}</dd>
                                    </div>
                                    <div class="flex justify-between">
                                        <dt>Perkiraan Panen</dt>
                                        <dd class="font-semibold text-stone-800">{{ $plant['harvest_days'] }}</dd>
                                    </div>
                                </dl>
                            </div>

                            <button type="button" onclick="openPlantModal(this)" data-name="{{ $plant['name'] }}"
                                data-category="{{ $plant['category'] }}" data-difficulty="{{ $plant['difficulty'] }}"
                                data-water="{{ $plant['water_interval'] }}" data-harvest="{{ $plant['harvest_days'] }}"
                                data-light="{{ $plant['light'] }}" data-temp="{{ $plant['temp'] }}"
                                data-notes="{{ $plant['notes'] }}"
                                class="mt-5 w-full min-h-[42px] px-4 py-2 rounded-lg border border-[#1F451A] text-[#1F451A] hover:bg-[#1F451A] hover:text-white text-xs font-semibold transition-colors">
                                Lihat Syarat Tumbuh
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            <div id="plant-empty-state"
                class="hidden mt-6 p-8 rounded-xl border border-dashed border-stone-300 bg-white text-center text-sm text-stone-600">
                Tidak ada varietas pada kategori ini. Pilih kategori lain untuk melihat daftar tanaman.
            </div>
        </div>
    </section>

    {{-- FITUR KOMENTAR HALAMAN UTAMA --}}
    <section id="komentar" class="bg-white py-14 sm:py-18">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10">
                <h2 class="text-2xl sm:text-3xl font-bold text-[#1E241E] tracking-tight">
                    Komentar &amp; Masukan Pengunjung
                </h2>
                <p class="mt-2 text-sm sm:text-base text-stone-600">
                    Tinggalkan catatan, pertanyaan, atau saran terkait pengembangan aplikasi PETIK. Komentar tersimpan
                    langsung ke database.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- Form Komentar --}}
                <div class="lg:col-span-5 p-6 rounded-xl border border-stone-200 bg-[#FAFAF8]">
                    <h3 class="text-base font-bold text-[#1E241E] mb-4">Tulis Komentar</h3>

                    @if (session('comment_success'))
                        <div role="status"
                            class="mb-4 p-3.5 rounded-lg bg-[#F2F5EE] border border-[#5B9A28] text-sm text-[#1F451A] font-medium">
                            {{ session('comment_success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert"
                            class="mb-4 p-3.5 rounded-lg bg-red-50 border border-red-200 text-xs text-red-800">
                            Mohon periksa kembali isian formulir komentar Anda.
                        </div>
                    @endif

                    <form action="{{ route('comments.store') }}" method="POST" id="comment-form" class="space-y-4">
                        @csrf

                        <div>
                            <label for="author_name" class="block text-xs font-semibold text-stone-700 mb-1.5">
                                Nama Lengkap
                            </label>
                            <input type="text" id="author_name" name="author_name" value="{{ old('author_name') }}"
                                required minlength="2" maxlength="100" placeholder="Contoh: Raka Pratama"
                                class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E] placeholder:text-stone-400">
                            @error('author_name')
                                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="author_role" class="block text-xs font-semibold text-stone-700 mb-1.5">
                                Peran
                            </label>
                            <select id="author_role" name="author_role"
                                class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]">
                                <option value="Siswa" {{ old('author_role') === 'Siswa' ? 'selected' : '' }}>Siswa
                                </option>
                                <option value="Guru" {{ old('author_role') === 'Guru' ? 'selected' : '' }}>Guru</option>
                                <option value="Pengunjung" {{ old('author_role') === 'Pengunjung' ? 'selected' : '' }}>
                                    Pengunjung</option>
                            </select>
                            @error('author_role')
                                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-semibold text-stone-700 mb-1.5">
                                Komentar
                            </label>
                            <textarea id="message" name="message" rows="4" required minlength="5" maxlength="500"
                                placeholder="Tulis masukan atau catatan Anda di sini..."
                                class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E] placeholder:text-stone-400">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" id="comment-submit-btn"
                            class="w-full min-h-[44px] px-5 py-2.5 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold transition-colors">
                            Kirim Komentar
                        </button>
                    </form>
                </div>

                {{-- Daftar Komentar --}}
                <div class="lg:col-span-7">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-bold text-[#1E241E]">
                            Daftar Komentar ({{ $comments->count() }})
                        </h3>
                    </div>

                    @if ($comments->isEmpty())
                        <div class="p-8 rounded-xl border border-dashed border-stone-300 bg-[#FAFAF8] text-center">
                            <p class="text-sm font-medium text-stone-700">Belum ada komentar.</p>
                            <p class="mt-1 text-xs text-stone-500">Jadilah yang pertama menulis komentar atau masukan
                                melalui formulir di samping.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($comments as $comment)
                                <article class="p-5 rounded-xl border border-stone-200 bg-white">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-2.5">
                                            <span
                                                class="w-8 h-8 rounded-lg bg-[#F2F5EE] text-[#1F451A] text-xs font-bold flex items-center justify-center"
                                                aria-hidden="true">
                                                {{ strtoupper(mb_substr($comment->author_name, 0, 1)) }}
                                            </span>
                                            <div>
                                                <p class="text-sm font-semibold text-[#1E241E]">
                                                    {{ $comment->author_name }}</p>
                                                <p class="text-xs text-stone-500">{{ $comment->author_role }}</p>
                                            </div>
                                        </div>
                                        <time datetime="{{ $comment->created_at->toIso8601String() }}"
                                            class="text-xs text-stone-500">
                                            {{ $comment->created_at->diffForHumans() }}
                                        </time>
                                    </div>
                                    <p class="mt-3 text-sm text-stone-700 leading-relaxed whitespace-pre-line">
                                        {{ $comment->message }}</p>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- MODAL SYARAT TUMBUH TANAMAN --}}
    <div id="plant-modal" role="dialog" aria-modal="true" aria-labelledby="plant-modal-title"
        class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/55">
        <div class="relative w-full max-w-lg rounded-2xl bg-white border border-stone-200 p-6 sm:p-7 shadow-xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p id="plant-modal-category" class="text-xs font-semibold text-[#4C8220]"></p>
                    <h3 id="plant-modal-title" class="mt-0.5 text-xl font-bold text-[#1E241E]"></h3>
                </div>
                <button type="button" onclick="closePlantModal()" aria-label="Tutup dialog"
                    class="min-w-[40px] min-h-[40px] rounded-lg border border-stone-200 hover:bg-stone-100 text-stone-700 font-bold flex items-center justify-center">
                    &times;
                </button>
            </div>

            <dl class="mt-5 space-y-3 text-sm border-y border-stone-200 py-4">
                <div class="flex justify-between gap-4">
                    <dt class="text-stone-500">Tingkat Kesulitan</dt>
                    <dd id="plant-modal-difficulty" class="font-semibold text-[#1E241E] text-right"></dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-stone-500">Interval Siram</dt>
                    <dd id="plant-modal-water" class="font-semibold text-[#1E241E] text-right"></dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-stone-500">Perkiraan Panen</dt>
                    <dd id="plant-modal-harvest" class="font-semibold text-[#1E241E] text-right"></dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-stone-500">Kebutuhan Cahaya</dt>
                    <dd id="plant-modal-light" class="font-semibold text-[#1E241E] text-right"></dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-stone-500">Suhu Ideal</dt>
                    <dd id="plant-modal-temp" class="font-semibold text-[#1E241E] text-right"></dd>
                </div>
            </dl>

            <p id="plant-modal-notes" class="mt-4 text-sm text-stone-600 leading-relaxed"></p>

            <div class="mt-6 flex justify-end">
                <button type="button" onclick="closePlantModal()"
                    class="min-h-[42px] px-5 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold">
                    Tutup
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Mobile menu toggle
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileBtn && mobileMenu) {
            mobileBtn.addEventListener('click', () => {
                const isHidden = mobileMenu.classList.toggle('hidden');
                mobileBtn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            });
        }

        // Feature accordion
        function toggleFeature(btnEl) {
            const currentItem = btnEl.closest('.feature-item');
            const currentPanel = currentItem.querySelector('.feature-panel');
            const isCurrentlyOpen = !currentPanel.classList.contains('hidden');

            document.querySelectorAll('.feature-item').forEach(item => {
                const btn = item.querySelector('button');
                const panel = item.querySelector('.feature-panel');
                const label = item.querySelector('.feature-toggle-label');

                panel.classList.add('hidden');
                btn.classList.remove('bg-[#F2F5EE]', 'text-[#1F451A]');
                btn.classList.add('bg-white', 'text-[#1E241E]');
                btn.setAttribute('aria-expanded', 'false');
                label.textContent = 'Buka';
            });

            if (!isCurrentlyOpen) {
                const label = btnEl.querySelector('.feature-toggle-label');
                currentPanel.classList.remove('hidden');
                btnEl.classList.remove('bg-white', 'text-[#1E241E]');
                btnEl.classList.add('bg-[#F2F5EE]', 'text-[#1F451A]');
                btnEl.setAttribute('aria-expanded', 'true');
                label.textContent = 'Tutup';
            }
        }

        // Filter kategori varietas tanaman + perbarui status tombol aktif
        function filterPlants(category, btnEl) {
            const cards = document.querySelectorAll('.plant-card');
            const buttons = document.querySelectorAll('.filter-btn');
            const emptyState = document.getElementById('plant-empty-state');

            buttons.forEach(btn => {
                btn.classList.remove('bg-[#1F451A]', 'text-white', 'border-[#1F451A]');
                btn.classList.add('bg-white', 'border-stone-300', 'text-stone-700', 'hover:bg-stone-50');
                btn.setAttribute('aria-pressed', 'false');
            });

            if (btnEl) {
                btnEl.classList.add('bg-[#1F451A]', 'text-white', 'border-[#1F451A]');
                btnEl.classList.remove('bg-white', 'border-stone-300', 'text-stone-700', 'hover:bg-stone-50');
                btnEl.setAttribute('aria-pressed', 'true');
            }

            let visibleCount = 0;
            cards.forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }
        }

        // Plant detail modal
        let lastFocusedButton = null;

        function openPlantModal(btnEl) {
            lastFocusedButton = btnEl;
            document.getElementById('plant-modal-title').textContent = btnEl.dataset.name;
            document.getElementById('plant-modal-category').textContent = btnEl.dataset.category;
            document.getElementById('plant-modal-difficulty').textContent = btnEl.dataset.difficulty;
            document.getElementById('plant-modal-water').textContent = btnEl.dataset.water;
            document.getElementById('plant-modal-harvest').textContent = btnEl.dataset.harvest;
            document.getElementById('plant-modal-light').textContent = btnEl.dataset.light;
            document.getElementById('plant-modal-temp').textContent = btnEl.dataset.temp;
            document.getElementById('plant-modal-notes').textContent = btnEl.dataset.notes;

            const modal = document.getElementById('plant-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            modal.querySelector('button').focus();
        }

        function closePlantModal() {
            const modal = document.getElementById('plant-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            if (lastFocusedButton) {
                lastFocusedButton.focus();
            }
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const modal = document.getElementById('plant-modal');
                if (modal && !modal.classList.contains('hidden')) {
                    closePlantModal();
                }
            }
        });

        // Loading state for comment form submission
        const commentForm = document.getElementById('comment-form');
        const commentSubmitBtn = document.getElementById('comment-submit-btn');
        if (commentForm && commentSubmitBtn) {
            commentForm.addEventListener('submit', () => {
                commentSubmitBtn.disabled = true;
                commentSubmitBtn.textContent = 'Mengirim...';
            });
        }
    </script>
@endpush
