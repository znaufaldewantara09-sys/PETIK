{{-- Halaman detail syarat tumbuh varietas dan form registrasi tanaman baru milik siswa --}}
@extends('layouts.user')

@section('title', 'Tanam ' . $plant->name)

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <a href="{{ route('catalog.index') }}" class="inline-block text-xs font-semibold text-stone-600 hover:text-[#1F451A]">
            Kembali ke Katalog Tanaman
        </a>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
            {{-- Info Varietas --}}
            <div class="md:col-span-5 rounded-xl border border-stone-200 bg-white overflow-hidden">
                @if ($plant->image)
                    <img src="{{ asset('storage/' . $plant->image) }}" alt="{{ $plant->name }}" width="480" height="300"
                        class="w-full h-48 object-cover">
                @endif
                <div class="p-5">
                    <p class="text-xs font-semibold text-[#4C8220]">{{ $plant->category?->name }}</p>
                    <h1 class="mt-1 text-xl font-bold text-[#1E241E]">{{ $plant->name }}</h1>
                    <p class="mt-2 text-sm text-stone-600 leading-relaxed">{{ $plant->description }}</p>

                    <dl class="mt-4 pt-4 border-t border-stone-200 space-y-2 text-xs">
                        <div class="flex justify-between">
                            <dt class="text-stone-500">Interval Siram</dt>
                            <dd class="font-semibold text-[#1E241E]">Tiap {{ $plant->water_interval }} hari</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-stone-500">Estimasi Panen</dt>
                            <dd class="font-semibold text-[#1E241E]">{{ $plant->harvest_days }} hari</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-stone-500">Cahaya</dt>
                            <dd class="font-semibold text-[#1E241E] text-right">{{ $plant->light_requirement }}</dd>
                        </div>
                        @if ($plant->temperature)
                            <div class="flex justify-between">
                                <dt class="text-stone-500">Suhu Ideal</dt>
                                <dd class="font-semibold text-[#1E241E]">{{ $plant->temperature }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            {{-- Form Registrasi Tanaman Siswa --}}
            <div class="md:col-span-7 rounded-xl border border-stone-200 bg-white p-6">
                <h2 class="text-lg font-bold text-[#1E241E]">Daftarkan ke Tanaman Saya</h2>
                <p class="mt-1 text-xs text-stone-600">
                    Jadwal penyiraman perdana dan perkiraan tanggal panen akan dihitung otomatis.
                </p>

                <form action="{{ route('user-plants.store') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <input type="hidden" name="plant_id" value="{{ $plant->id }}">

                    <div>
                        <label for="custom_name" class="block text-xs font-semibold text-stone-700 mb-1.5">
                            Nama Panggilan Pot (opsional)
                        </label>
                        <input type="text" id="custom_name" name="custom_name" value="{{ old('custom_name') }}"
                            maxlength="255" placeholder="Contoh: {{ $plant->name }} Polybag 1"
                            class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]">
                        @error('custom_name')
                            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="planting_date" class="block text-xs font-semibold text-stone-700 mb-1.5">
                                Tanggal Mulai Tanam
                            </label>
                            <input type="date" id="planting_date" name="planting_date"
                                value="{{ old('planting_date', today()->toDateString()) }}"
                                max="{{ today()->toDateString() }}" required
                                class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]">
                            @error('planting_date')
                                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="planting_medium" class="block text-xs font-semibold text-stone-700 mb-1.5">
                                Media Tanam
                            </label>
                            <select id="planting_medium" name="planting_medium" required
                                class="w-full min-h-[42px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]">
                                @foreach (['Polybag', 'Tanah / Pot', 'Hidroponik', 'Bedengan Kebun'] as $medium)
                                    <option value="{{ $medium }}"
                                        {{ old('planting_medium') === $medium ? 'selected' : '' }}>
                                        {{ $medium }}
                                    </option>
                                @endforeach
                            </select>
                            @error('planting_medium')
                                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-xs font-semibold text-stone-700 mb-1.5">
                            Catatan Awal (opsional)
                        </label>
                        <textarea id="notes" name="notes" rows="2" maxlength="1000"
                            placeholder="Lokasi pot atau kondisi bibit awal..."
                            class="w-full px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]">{{ old('notes') }}</textarea>
                    </div>

                    {{-- Preview Kalkulasi Otomatis --}}
                    <div class="p-3.5 rounded-lg bg-[#F2F5EE] border border-[#5B9A28]/30 text-xs text-[#1F451A] space-y-1">
                        <p>Siram perdana: <strong id="preview-watering">-</strong></p>
                        <p>Perkiraan panen: <strong id="preview-harvest">-</strong></p>
                    </div>

                    <button type="submit"
                        class="w-full min-h-[44px] px-5 py-2.5 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold transition-colors">
                        Mulai Tanam Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

{{-- Script JavaScript untuk menghitung preview jadwal siram & panen secara langsung saat tanggal tanam diubah --}}
@push('scripts')
    <script>
        const dateInput = document.getElementById('planting_date');
        const waterInterval = {{ $plant->water_interval }};
        const harvestDays = {{ $plant->harvest_days }};

        function updateSchedulePreview() {
            if (!dateInput.value) return;
            const base = new Date(dateInput.value + 'T00:00:00');
            const nextWater = new Date(base);
            nextWater.setDate(base.getDate() + waterInterval);

            const estHarvest = new Date(base);
            estHarvest.setDate(base.getDate() + harvestDays);

            const fmt = {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            };
            document.getElementById('preview-watering').textContent = nextWater.toLocaleDateString('id-ID', fmt);
            document.getElementById('preview-harvest').textContent = estHarvest.toLocaleDateString('id-ID', fmt);
        }

        if (dateInput) {
            updateSchedulePreview();
            dateInput.addEventListener('change', updateSchedulePreview);
        }
    </script>
@endpush
