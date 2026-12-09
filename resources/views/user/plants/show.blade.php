{{-- Halaman Detail Monitoring Tanaman Siswa (Care Logs, Growth Logs + Chart.js, Harvest Logs, QR Code, dan Export PDF) --}}
@extends('layouts.user')

@section('title', $userPlant->custom_name)

{{-- @section('content') mendefinisikan isi konten utama yang masuk ke @yield('content') di layout --}}
@section('content')
    <div class="space-y-6">
        @if (session('success'))
            <div role="status"
                class="p-3.5 rounded-lg bg-[#F2F5EE] border border-[#5B9A28] text-sm text-[#1F451A] font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="p-3.5 rounded-lg bg-red-50 border border-red-200 text-sm text-red-800 font-medium">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <a href="{{ route('user-plants.index') }}" class="text-xs font-semibold text-stone-600 hover:text-[#1F451A]">
                    Kembali ke Tanaman Saya
                </a>
                <h1 class="mt-1 text-2xl font-bold text-[#1E241E]">{{ $userPlant->custom_name }}</h1>
                <p class="text-sm text-stone-600">
                    {{ $userPlant->plant->name }} ({{ $userPlant->plant->category?->name }}) &bull; Media:
                    {{ $userPlant->planting_medium }}
                </p>
            </div>

            {{-- Tombol aksi cepat: Unduh PDF, Cetak QR Code Pot, dan Hapus Tanaman --}}
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('user-plants.export-pdf', $userPlant) }}"
                    class="min-h-[40px] inline-flex items-center px-4 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-xs font-semibold text-white">
                    Unduh Jurnal PDF
                </a>

                <a href="{{ route('user-plants.qr', $userPlant) }}"
                    class="min-h-[40px] inline-flex items-center px-4 py-2 rounded-lg border border-[#1F451A] bg-white hover:bg-[#F2F5EE] text-xs font-semibold text-[#1F451A]">
                    Cetak QR Code Pot
                </a>

                <form action="{{ route('user-plants.destroy', $userPlant) }}" method="POST"
                    onsubmit="return confirm('Hapus tanaman {{ $userPlant->custom_name }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="min-h-[40px] px-4 py-2 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-xs font-semibold text-red-700">
                        Hapus Tanaman
                    </button>
                </form>
            </div>
        </div>

        {{-- Ringkasan Jadwal --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 rounded-xl border border-stone-200 bg-white">
                <p class="text-xs text-stone-500">Status Fase</p>
                <p class="mt-1 text-lg font-bold text-[#1F451A]">{{ $userPlant->status }}</p>
            </div>
            <div class="p-4 rounded-xl border border-stone-200 bg-white">
                <p class="text-xs text-stone-500">Umur Tanam</p>
                <p class="mt-1 text-lg font-bold text-[#1E241E]">Hari ke-{{ $daysPlanted }}</p>
            </div>
            <div class="p-4 rounded-xl border border-stone-200 bg-white">
                <p class="text-xs text-stone-500">Siram Berikutnya</p>
                <p class="mt-1 text-lg font-bold text-[#1F451A]">{{ $userPlant->next_watering?->format('d M Y') ?? '-' }}
                </p>
            </div>
            <div class="p-4 rounded-xl border border-stone-200 bg-white">
                <p class="text-xs text-stone-500">Estimasi Panen</p>
                <p class="mt-1 text-lg font-bold text-[#1E241E]">{{ $userPlant->estimated_harvest->format('d M Y') }}</p>
            </div>
        </div>

        {{-- Grid Utama: Form Catat Perawatan + Riwayat & Pengingat --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Form Catat Perawatan Harian --}}
            <div class="lg:col-span-5 rounded-xl border border-stone-200 bg-white p-6">
                <h2 class="text-base font-bold text-[#1E241E]">Catat Perawatan Harian</h2>
                <p class="mt-1 text-xs text-stone-600">
                    Jika memilih tindakan Siram, jadwal penyiraman berikutnya dan pengingat otomatis diperbarui.
                </p>

                <form action="{{ route('care-logs.store', $userPlant) }}" method="POST" enctype="multipart/form-data"
                    class="mt-4 space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="action_type" class="block text-xs font-semibold text-stone-700 mb-1">Jenis
                                Tindakan</label>
                            <select id="action_type" name="action_type" required
                                class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm">
                                @foreach (['Siram', 'Pupuk', 'Semprot', 'Pangkas', 'Ganti Media'] as $type)
                                    <option value="{{ $type }}"
                                        {{ old('action_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                                @endforeach
                            </select>
                            @error('action_type')
                                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="action_date" class="block text-xs font-semibold text-stone-700 mb-1">Tanggal</label>
                            <input type="date" id="action_date" name="action_date"
                                value="{{ old('action_date', today()->toDateString()) }}"
                                max="{{ today()->toDateString() }}" required
                                class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm">
                            @error('action_date')
                                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="amount_or_dose" class="block text-xs font-semibold text-stone-700 mb-1">Takaran / Dosis
                            (opsional)</label>
                        <input type="text" id="amount_or_dose" name="amount_or_dose" value="{{ old('amount_or_dose') }}"
                            maxlength="100" placeholder="Contoh: 250 ml air"
                            class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm">
                    </div>

                    {{-- Pemakaian Bahan Inventaris Sekolah --}}
                    <div class="p-3.5 rounded-lg bg-[#FAFAF8] border border-stone-200 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-stone-700">Bahan Inventaris Dipakai (opsional)</span>
                            <button type="button" onclick="addSupplyRow()"
                                class="text-xs font-semibold text-[#1F451A] hover:underline">
                                + Tambah Bahan
                            </button>
                        </div>

                        <div id="supply-rows" class="space-y-2">
                            <div class="supply-row grid grid-cols-12 gap-2">
                                <div class="col-span-7">
                                    <label class="sr-only">Pilih bahan</label>
                                    <select name="supplies[0][supply_id]"
                                        class="w-full min-h-[38px] px-2.5 py-1.5 rounded-lg border border-stone-300 bg-white text-xs">
                                        <option value="">Tidak pakai bahan</option>
                                        @foreach ($supplies as $sup)
                                            <option value="{{ $sup->id }}">
                                                {{ $sup->name }} (Sisa: {{ number_format((float) $sup->stock_qty, 0) }}
                                                {{ $sup->unit }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-span-5">
                                    <label class="sr-only">Jumlah dipakai</label>
                                    <input type="number" name="supplies[0][qty_used]" step="0.01" min="0.01"
                                        placeholder="Jumlah"
                                        class="w-full min-h-[38px] px-2.5 py-1.5 rounded-lg border border-stone-300 bg-white text-xs">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-xs font-semibold text-stone-700 mb-1">Catatan
                            Kondisi</label>
                        <textarea id="notes" name="notes" rows="2" maxlength="500" placeholder="Catatan kondisi daun atau tanah..."
                            class="w-full px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm">{{ old('notes') }}</textarea>
                    </div>

                    <div>
                        <label for="photo" class="block text-xs font-semibold text-stone-700 mb-1">Foto Bukti (opsional,
                            maks 2 MB)</label>
                        <input type="file" id="photo" name="photo"
                            accept="image/jpeg,image/png,image/jpg,image/webp"
                            class="block w-full text-xs text-stone-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-stone-300 file:bg-white file:text-xs file:font-semibold">
                    </div>

                    <button type="submit"
                        class="w-full min-h-[42px] px-4 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold">
                        Simpan Tindakan Perawatan
                    </button>
                </form>
            </div>

            {{-- Kolom Kanan: Riwayat Perawatan & Antrean Pengingat --}}
            <div class="lg:col-span-7 space-y-6">
                {{-- Riwayat Perawatan --}}
                <div class="rounded-xl border border-stone-200 bg-white p-6">
                    <h2 class="text-base font-bold text-[#1E241E] mb-4">Riwayat Perawatan
                        ({{ $userPlant->careLogs->count() }})</h2>

                    @if ($userPlant->careLogs->isEmpty())
                        <p class="text-sm text-stone-500">Belum ada catatan perawatan untuk tanaman ini.</p>
                    @else
                        <div class="space-y-3">
                            @foreach ($userPlant->careLogs->sortByDesc('action_date') as $log)
                                <div class="p-4 rounded-xl border border-stone-200 bg-[#FAFAF8] text-sm">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span
                                            class="px-2.5 py-0.5 rounded-md bg-[#F2F5EE] text-[#1F451A] text-xs font-semibold">
                                            {{ $log->action_type }}
                                        </span>
                                        <span class="text-xs text-stone-500">
                                            {{ $log->action_date->format('d M Y') }}
                                            {{ $log->action_time ? '• ' . substr($log->action_time, 0, 5) : '' }}
                                        </span>
                                    </div>

                                    @if ($log->amount_or_dose)
                                        <p class="mt-2 text-xs text-stone-700">Takaran: <span
                                                class="font-medium">{{ $log->amount_or_dose }}</span></p>
                                    @endif

                                    @if ($log->notes)
                                        <p class="mt-1 text-xs text-stone-600">{{ $log->notes }}</p>
                                    @endif

                                    @if ($log->supplyUsages->isNotEmpty())
                                        <div class="mt-2.5 pt-2 border-t border-stone-200">
                                            <p class="text-[11px] font-semibold text-stone-500 mb-1">Bahan digunakan:</p>
                                            <ul class="space-y-0.5 text-xs text-stone-700">
                                                @foreach ($log->supplyUsages as $usage)
                                                    <li>
                                                        &bull; {{ $usage->supply->name }}:
                                                        {{ number_format((float) $usage->qty_used, 2) }}
                                                        {{ $usage->supply->unit }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    @if ($log->photo)
                                        <div class="mt-3">
                                            <img src="{{ asset('storage/' . $log->photo) }}"
                                                alt="Bukti perawatan {{ $log->action_type }}" width="160"
                                                height="120"
                                                class="w-40 h-28 object-cover rounded-lg border border-stone-200">
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Antrean Pengingat --}}
                <div class="rounded-xl border border-stone-200 bg-white p-6">
                    <h2 class="text-base font-bold text-[#1E241E] mb-3">Antrean Pengingat</h2>
                    @if ($userPlant->reminders->isEmpty())
                        <p class="text-sm text-stone-500">Belum ada pengingat untuk tanaman ini.</p>
                    @else
                        <div class="space-y-2">
                            @foreach ($userPlant->reminders as $reminder)
                                <div
                                    class="flex items-center justify-between gap-3 p-3 rounded-lg bg-[#FAFAF8] border border-stone-200 text-xs">
                                    <div>
                                        <span class="font-semibold text-[#1E241E]">{{ $reminder->type }}</span>
                                        <span class="text-stone-600 ml-2">{{ $reminder->message }}</span>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <span
                                            class="text-stone-500">{{ $reminder->reminder_date->format('d M Y') }}</span>
                                        <span
                                            class="px-2 py-0.5 rounded bg-white border border-stone-200 font-semibold text-[#1F451A]">{{ $reminder->status }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Section Jurnal Pertumbuhan Fisik & Grafik Chart.js --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Form Catat Pertumbuhan --}}
            <div class="lg:col-span-5 rounded-xl border border-stone-200 bg-white p-6">
                <h2 class="text-base font-bold text-[#1E241E]">Catat Pertumbuhan Fisik</h2>
                <p class="mt-1 text-xs text-stone-600">
                    Ukur tinggi tanaman dan jumlah daun secara berkala untuk melihat grafik perkembangan.
                </p>

                <form action="{{ route('growth-logs.store', $userPlant) }}" method="POST" enctype="multipart/form-data"
                    class="mt-4 space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="log_date" class="block text-xs font-semibold text-stone-700 mb-1">Tanggal
                                Ukur</label>
                            <input type="date" id="log_date" name="log_date"
                                value="{{ old('log_date', today()->toDateString()) }}"
                                min="{{ $userPlant->planting_date->toDateString() }}"
                                max="{{ today()->toDateString() }}" required
                                class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm">
                            @error('log_date')
                                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="growth_stage" class="block text-xs font-semibold text-stone-700 mb-1">Fase
                                Pertumbuhan</label>
                            <select id="growth_stage" name="growth_stage" required
                                class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm">
                                @foreach (['Semai', 'Vegetatif', 'Bunga', 'Pembuahan'] as $stage)
                                    <option value="{{ $stage }}"
                                        {{ old('growth_stage') === $stage ? 'selected' : '' }}>{{ $stage }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="height_cm" class="block text-xs font-semibold text-stone-700 mb-1">Tinggi Tanaman
                                (cm)</label>
                            <input type="number" id="height_cm" name="height_cm" step="0.1" min="0"
                                max="1000" value="{{ old('height_cm') }}" placeholder="Contoh: 12.5"
                                class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm">
                        </div>

                        <div>
                            <label for="leaf_count" class="block text-xs font-semibold text-stone-700 mb-1">Jumlah Daun
                                (helai)</label>
                            <input type="number" id="leaf_count" name="leaf_count" min="0"
                                value="{{ old('leaf_count') }}" placeholder="Contoh: 8"
                                class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="health_condition" class="block text-xs font-semibold text-stone-700 mb-1">Kondisi
                            Kesehatan</label>
                        <select id="health_condition" name="health_condition" required
                            class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm">
                            @foreach (['Normal', 'Sangat Subur', 'Kerdil', 'Layu', 'Sakit'] as $cond)
                                <option value="{{ $cond }}"
                                    {{ old('health_condition') === $cond ? 'selected' : '' }}>{{ $cond }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="growth_notes" class="block text-xs font-semibold text-stone-700 mb-1">Catatan
                            (opsional)</label>
                        <textarea id="growth_notes" name="notes" rows="2" maxlength="500"
                            placeholder="Perkembangan batang atau warna daun..."
                            class="w-full px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm"></textarea>
                    </div>

                    <div>
                        <label for="growth_photo" class="block text-xs font-semibold text-stone-700 mb-1">Foto Mingguan
                            (opsional)</label>
                        <input type="file" id="growth_photo" name="photo"
                            accept="image/jpeg,image/png,image/jpg,image/webp"
                            class="block w-full text-xs text-stone-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-stone-300 file:bg-white file:text-xs file:font-semibold">
                    </div>

                    <button type="submit"
                        class="w-full min-h-[42px] px-4 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold">
                        Simpan Jurnal Pertumbuhan
                    </button>
                </form>
            </div>

            {{-- Grafik Chart.js + Daftar Jurnal Pertumbuhan --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="rounded-xl border border-stone-200 bg-white p-6">
                    <h2 class="text-base font-bold text-[#1E241E] mb-3">Grafik Pertumbuhan (Chart.js)</h2>

                    @if ($userPlant->growthLogs->isEmpty())
                        <div
                            class="p-6 rounded-xl border border-dashed border-stone-300 bg-[#FAFAF8] text-center text-sm text-stone-600">
                            Belum ada data pengukuran. Catat pengukuran pertama untuk menampilkan grafik kurva pertumbuhan.
                        </div>
                    @else
                        <div class="relative h-64">
                            <canvas id="growthChart"></canvas>
                        </div>
                    @endif
                </div>

                @if ($userPlant->growthLogs->isNotEmpty())
                    <div class="rounded-xl border border-stone-200 bg-white p-6">
                        <h2 class="text-base font-bold text-[#1E241E] mb-3">Riwayat Pengukuran
                            ({{ $userPlant->growthLogs->count() }})</h2>
                        <div class="space-y-2.5">
                            @foreach ($userPlant->growthLogs->sortByDesc('log_date') as $gLog)
                                <div
                                    class="p-3.5 rounded-xl border border-stone-200 bg-[#FAFAF8] text-xs flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <span
                                            class="font-semibold text-[#1E241E]">{{ $gLog->log_date->format('d M Y') }}</span>
                                        <span
                                            class="ml-2 px-2 py-0.5 rounded bg-[#F2F5EE] text-[#1F451A] font-semibold">{{ $gLog->growth_stage }}</span>
                                        <span
                                            class="ml-1 px-2 py-0.5 rounded bg-white border border-stone-200 text-stone-700">{{ $gLog->health_condition }}</span>
                                        @if ($gLog->notes)
                                            <p class="mt-1 text-stone-600">{{ $gLog->notes }}</p>
                                        @endif
                                    </div>
                                    <div class="text-right font-semibold text-[#1E241E]">
                                        <span>{{ $gLog->height_cm !== null ? $gLog->height_cm . ' cm' : '-' }}</span>
                                        <span class="text-stone-400 mx-1">/</span>
                                        <span>{{ $gLog->leaf_count !== null ? $gLog->leaf_count . ' helai' : '-' }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Section Realisasi Panen & Evaluasi Akurasi --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-5 rounded-xl border border-stone-200 bg-white p-6">
                <h2 class="text-base font-bold text-[#1E241E]">Catat Realisasi Panen</h2>
                <p class="mt-1 text-xs text-stone-600">
                    Catat hasil panen aktual untuk mengevaluasi ketepatan waktu dan menutup siklus tanaman.
                </p>

                @if ($userPlant->status === 'Selesai')
                    <div
                        class="mt-4 p-4 rounded-xl bg-[#F2F5EE] border border-[#5B9A28]/40 text-xs text-[#1F451A] font-medium">
                        Siklus budidaya tanaman ini sudah selesai dipanen.
                    </div>
                @else
                    <form action="{{ route('harvest-logs.store', $userPlant) }}" method="POST"
                        enctype="multipart/form-data" class="mt-4 space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="harvest_date" class="block text-xs font-semibold text-stone-700 mb-1">Tanggal
                                    Panen</label>
                                <input type="date" id="harvest_date" name="harvest_date"
                                    value="{{ old('harvest_date', today()->toDateString()) }}"
                                    min="{{ $userPlant->planting_date->toDateString() }}"
                                    max="{{ today()->toDateString() }}" required
                                    class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm">
                                @error('harvest_date')
                                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="quality_rating" class="block text-xs font-semibold text-stone-700 mb-1">Grade
                                    Kualitas</label>
                                <select id="quality_rating" name="quality_rating" required
                                    class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm">
                                    @foreach (['Grade A', 'Grade B', 'Grade C'] as $grade)
                                        <option value="{{ $grade }}"
                                            {{ old('quality_rating') === $grade ? 'selected' : '' }}>{{ $grade }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="yield_quantity" class="block text-xs font-semibold text-stone-700 mb-1">Jumlah
                                    Hasil Panen</label>
                                <input type="number" id="yield_quantity" name="yield_quantity" step="0.01"
                                    min="0.01" value="{{ old('yield_quantity') }}" required
                                    placeholder="Contoh: 450"
                                    class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm">
                                @error('yield_quantity')
                                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="unit"
                                    class="block text-xs font-semibold text-stone-700 mb-1">Satuan</label>
                                <select id="unit" name="unit" required
                                    class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm">
                                    @foreach (['gram', 'kg', 'ikat', 'buah', 'batang'] as $unit)
                                        <option value="{{ $unit }}"
                                            {{ old('unit') === $unit ? 'selected' : '' }}>{{ $unit }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="harvest_notes" class="block text-xs font-semibold text-stone-700 mb-1">Catatan
                                Evaluasi Panen</label>
                            <textarea id="harvest_notes" name="notes" rows="2" maxlength="500" placeholder="Kondisi hasil panen..."
                                class="w-full px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm">{{ old('notes') }}</textarea>
                        </div>

                        <div>
                            <label for="harvest_photo" class="block text-xs font-semibold text-stone-700 mb-1">Foto Hasil
                                Panen (opsional)</label>
                            <input type="file" id="harvest_photo" name="photo"
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                class="block w-full text-xs text-stone-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-stone-300 file:bg-white file:text-xs file:font-semibold">
                        </div>

                        <button type="submit"
                            class="w-full min-h-[42px] px-4 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold">
                            Simpan Realisasi Panen
                        </button>
                    </form>
                @endif
            </div>

            <div class="lg:col-span-7 rounded-xl border border-stone-200 bg-white p-6">
                <h2 class="text-base font-bold text-[#1E241E] mb-3">Hasil Evaluasi Panen</h2>

                @if ($userPlant->harvestLogs->isEmpty())
                    <div
                        class="p-6 rounded-xl border border-dashed border-stone-300 bg-[#FAFAF8] text-center text-sm text-stone-600">
                        Belum ada catatan panen untuk tanaman ini.
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($userPlant->harvestLogs as $hLog)
                            <div class="p-4 rounded-xl border border-stone-200 bg-[#FAFAF8] text-sm">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-bold text-[#1E241E]">
                                        {{ number_format((float) $hLog->yield_quantity, 2) }} {{ $hLog->unit }}
                                        ({{ $hLog->quality_rating }})
                                    </span>
                                    <span
                                        class="px-2.5 py-0.5 rounded-md bg-[#F2F5EE] text-[#1F451A] text-xs font-semibold">
                                        {{ $hLog->harvest_accuracy }}
                                    </span>
                                </div>
                                <p class="mt-1.5 text-xs text-stone-600">
                                    Dipanen pada {{ $hLog->harvest_date->format('d M Y') }} (umur
                                    {{ $hLog->days_from_planting }} hari dari target {{ $userPlant->plant->harvest_days }}
                                    hari).
                                </p>
                                @if ($hLog->notes)
                                    <p class="mt-1 text-xs text-stone-600">{{ $hLog->notes }}</p>
                                @endif
                                @if ($hLog->photo)
                                    <div class="mt-3">
                                        <img src="{{ asset('storage/' . $hLog->photo) }}" alt="Foto hasil panen"
                                            width="160" height="120"
                                            class="w-40 h-28 object-cover rounded-lg border border-stone-200">
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

{{-- Script dinamis untuk menambah baris bahan inventaris dan merender grafik kurva Chart.js --}}
{{-- @push('scripts') menyisipkan script JS ini ke bagian @stack('scripts') di bawah layout --}}
@push('scripts')
    @if ($userPlant->growthLogs->isNotEmpty())
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('growthChart');
            if (ctx) {
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        {{-- @json(...) mengubah array/Collection PHP menjadi array JavaScript untuk Chart.js --}}
                        labels: @json($growthLabels),
                        datasets: [{
                                label: 'Tinggi (cm)',
                                data: @json($growthHeights),
                                borderColor: '#1F451A',
                                backgroundColor: 'rgba(31, 69, 26, 0.1)',
                                tension: 0.3,
                                yAxisID: 'y',
                            },
                            {
                                label: 'Jumlah Daun',
                                data: @json($growthLeaves),
                                borderColor: '#5B9A28',
                                backgroundColor: 'rgba(91, 154, 40, 0.1)',
                                tension: 0.3,
                                yAxisID: 'y1',
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                type: 'linear',
                                position: 'left',
                                beginAtZero: true
                            },
                            y1: {
                                type: 'linear',
                                position: 'right',
                                beginAtZero: true,
                                grid: {
                                    drawOnChartArea: false
                                }
                            }
                        }
                    }
                });
            }
        </script>
    @endif
    <script>
        let supplyIndex = 1;

        function addSupplyRow() {
            const container = document.getElementById('supply-rows');
            const firstRow = container.querySelector('.supply-row');
            const clone = firstRow.cloneNode(true);

            const select = clone.querySelector('select');
            const input = clone.querySelector('input');

            select.name = `supplies[${supplyIndex}][supply_id]`;
            select.selectedIndex = 0;

            input.name = `supplies[${supplyIndex}][qty_used]`;
            input.value = '';

            container.appendChild(clone);
            supplyIndex++;
        }
    </script>
@endpush
