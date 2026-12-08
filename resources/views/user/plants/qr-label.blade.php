{{-- Halaman cetak label QR Code identitas pot tanaman siswa --}}
@extends('layouts.user')

@section('title', 'Label QR Pot: ' . $userPlant->custom_name)

@section('content')
<div class="max-w-lg mx-auto space-y-5">
    <div class="flex items-center justify-between gap-3 print:hidden">
        <a href="{{ route('user-plants.show', $userPlant) }}" class="text-xs font-semibold text-stone-600 hover:text-[#1F451A]">
            Kembali ke Detail Tanaman
        </a>

        <button type="button" onclick="window.print()" class="min-h-[40px] px-4 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-xs font-semibold">
            Cetak Label Pot
        </button>
    </div>

    {{-- Kartu Label Pot Siap Cetak --}}
    <div class="rounded-2xl border-2 border-[#1F451A] bg-white p-6 text-center space-y-4">
        <div class="flex items-center justify-center gap-2 border-b border-stone-200 pb-3">
            <img src="{{ asset('images/logo-petik.png') }}" alt="Logo PETIK" width="28" height="28" class="w-7 h-7 object-contain">
            <span class="font-bold text-sm text-[#1F451A] tracking-wide">LABEL IDENTITAS POT PETIK</span>
        </div>

        {{-- {!! $qrSvg !!} menampilkan SVG mentah tanpa escaping HTML agar gambar QR Code ter-render --}}
        <div class="inline-block p-3 rounded-xl border border-stone-200 bg-white">
            {!! $qrSvg !!}
        </div>

        <div>
            <h1 class="text-xl font-bold text-[#1E241E]">{{ $userPlant->custom_name }}</h1>
            <p class="text-sm text-[#4C8220] font-semibold">
                {{ $userPlant->plant->name }} ({{ $userPlant->plant->category?->name }})
            </p>
        </div>

        <dl class="grid grid-cols-2 gap-3 text-left text-xs bg-[#FAFAF8] p-4 rounded-xl border border-stone-200">
            <div>
                <dt class="text-stone-500">Pemilik</dt>
                <dd class="font-semibold text-[#1E241E]">{{ $userPlant->user->name }}</dd>
            </div>
            <div>
                <dt class="text-stone-500">Media Tanam</dt>
                <dd class="font-semibold text-[#1E241E]">{{ $userPlant->planting_medium }}</dd>
            </div>
            <div>
                <dt class="text-stone-500">Tanggal Tanam</dt>
                <dd class="font-semibold text-[#1E241E]">{{ $userPlant->planting_date->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-stone-500">Estimasi Panen</dt>
                <dd class="font-semibold text-[#1F451A]">{{ $userPlant->estimated_harvest->format('d M Y') }}</dd>
            </div>
        </dl>

        <p class="text-[11px] text-stone-500">
            Pindai QR Code ini untuk membuka catatan perawatan dan pertumbuhan tanaman.
        </p>
    </div>
</div>
@endsection
