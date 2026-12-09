{{-- Halaman publik (read-only) yang tampil saat QR Code pot di-scan lewat kamera HP --}}
@extends('layouts.guest')

@section('title', 'Info Pot: ' . $userPlant->custom_name . ' | PETIK')

{{-- @section('content') mengisi bagian utama layout guest --}}
@section('content')
<section class="py-8 sm:py-12 px-4 sm:px-6">
    <div class="max-w-xl mx-auto space-y-5">
        {{-- Kartu Identitas Pot Tanaman --}}
        <div class="rounded-2xl border border-stone-200 bg-white p-6 space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-[#4C8220]">
                        {{ $userPlant->plant->category?->name ?? 'Tanaman Budidaya' }}
                    </p>
                    <h1 class="mt-1 text-2xl font-bold text-[#1E241E]">
                        {{ $userPlant->custom_name }}
                    </h1>
                    <p class="text-sm text-stone-600">
                        {{ $userPlant->plant->name }} &bull; Media: {{ $userPlant->planting_medium }}
                    </p>
                </div>

                <span class="px-3 py-1 rounded-lg bg-[#F2F5EE] text-[#1F451A] text-xs font-semibold shrink-0">
                    {{ $userPlant->status }}
                </span>
            </div>

            {{-- Ringkasan Pemilik & Jadwal --}}
            <dl class="grid grid-cols-2 gap-3 text-xs bg-[#FAFAF8] p-4 rounded-xl border border-stone-200">
                <div>
                    <dt class="text-stone-500">Pemilik Pot</dt>
                    <dd class="font-semibold text-[#1E241E] mt-0.5">{{ $userPlant->user->name }}</dd>
                </div>
                <div>
                    <dt class="text-stone-500">Umur Tanam</dt>
                    <dd class="font-semibold text-[#1E241E] mt-0.5">Hari ke-{{ $daysPlanted }}</dd>
                </div>
                <div>
                    <dt class="text-stone-500">Tanggal Tanam</dt>
                    <dd class="font-semibold text-[#1E241E] mt-0.5">{{ $userPlant->planting_date->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-stone-500">Siram Berikutnya</dt>
                    <dd class="font-semibold text-[#1F451A] mt-0.5">{{ $userPlant->next_watering?->format('d M Y') ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-stone-500">Terakhir Disiram</dt>
                    <dd class="font-semibold text-[#1E241E] mt-0.5">{{ $userPlant->last_watered?->format('d M Y') ?? 'Belum tercatat' }}</dd>
                </div>
                <div>
                    <dt class="text-stone-500">Estimasi Panen</dt>
                    <dd class="font-semibold text-[#1E241E] mt-0.5">{{ $userPlant->estimated_harvest->format('d M Y') }}</dd>
                </div>
            </dl>
        </div>

        {{-- Ringkasan Perawatan Terbaru --}}
        <div class="rounded-2xl border border-stone-200 bg-white p-6">
            <h2 class="text-base font-bold text-[#1E241E] mb-3">Perawatan Terbaru</h2>
            @forelse ($userPlant->careLogs as $log)
                <div class="py-2.5 border-b border-stone-100 last:border-b-0 flex items-center justify-between gap-2 text-xs">
                    <div>
                        <span class="font-semibold text-[#1F451A]">{{ $log->action_type }}</span>
                        @if ($log->notes)
                            <p class="text-stone-600 mt-0.5">{{ $log->notes }}</p>
                        @endif
                    </div>
                    <span class="text-stone-500 shrink-0">{{ $log->action_date->format('d M Y') }}</span>
                </div>
            @empty
                <p class="text-xs text-stone-500">Belum ada catatan perawatan.</p>
            @endforelse
        </div>

        {{-- Ringkasan Pengukuran Fisik Terbaru --}}
        <div class="rounded-2xl border border-stone-200 bg-white p-6">
            <h2 class="text-base font-bold text-[#1E241E] mb-3">Perkembangan Fisik Terbaru</h2>
            @forelse ($userPlant->growthLogs as $gLog)
                <div class="py-2.5 border-b border-stone-100 last:border-b-0 flex items-center justify-between gap-2 text-xs">
                    <div>
                        <span class="font-semibold text-[#1E241E]">{{ $gLog->growth_stage }}</span>
                        <span class="text-stone-500 ml-1">({{ $gLog->health_condition }})</span>
                    </div>
                    <div class="text-right font-semibold text-[#1F451A] shrink-0">
                        {{ $gLog->height_cm !== null ? $gLog->height_cm . ' cm' : '-' }} /
                        {{ $gLog->leaf_count !== null ? $gLog->leaf_count . ' daun' : '-' }}
                    </div>
                </div>
            @empty
                <p class="text-xs text-stone-500">Belum ada pengukuran pertumbuhan.</p>
            @endforelse
        </div>

        {{-- Ringkasan Hasil Panen jika sudah selesai --}}
        @if ($userPlant->harvestLogs->isNotEmpty())
            <div class="rounded-2xl border border-[#5B9A28]/40 bg-[#F2F5EE] p-6">
                <h2 class="text-base font-bold text-[#1F451A] mb-2">Realisasi Panen</h2>
                @foreach ($userPlant->harvestLogs as $hLog)
                    <p class="text-xs text-[#1E241E]">
                        <strong>{{ number_format((float) $hLog->yield_quantity, 2) }} {{ $hLog->unit }}</strong>
                        ({{ $hLog->quality_rating }}) &bull; {{ $hLog->harvest_accuracy }}
                        pada {{ $hLog->harvest_date->format('d M Y') }}.
                    </p>
                @endforeach
            </div>
        @endif

        <div class="text-center pt-2">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-[#1F451A] hover:underline">
                Kembali ke Beranda PETIK
            </a>
        </div>
    </div>
</section>
@endsection
