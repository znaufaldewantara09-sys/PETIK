{{-- Halaman Dashboard utama Siswa dengan ringkasan tanaman, pengingat jatuh tempo, dan tanaman terbaru --}}
@extends('layouts.user')

@section('title', 'Dashboard Siswa PETIK')

@section('content')
<div class="space-y-6">
    @if (session('success'))
        <div role="status" class="p-3.5 rounded-lg bg-[#F2F5EE] border border-[#5B9A28] text-sm text-[#1F451A] font-medium">
            {{ session('success') }}
        </div>
    @endif

    {{-- Header & Ringkasan --}}
    <div class="rounded-2xl border border-stone-200 bg-white p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold text-[#4C8220]">Panel Siswa</p>
                <h1 class="mt-1 text-2xl font-bold text-[#1E241E]">
                    Selamat datang, {{ auth()->user()->name }}
                </h1>
                <p class="mt-1 text-sm text-stone-600">
                    Pantau jadwal penyiraman hari ini dan perkembangan tanaman budidaya Anda.
                </p>
            </div>

            <a href="{{ route('catalog.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold transition-colors">
                Tanam Varietas Baru
            </a>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-4 rounded-xl border border-stone-200 bg-[#FAFAF8]">
                <p class="text-xs font-medium text-stone-500">Total Tanaman Saya</p>
                <p class="mt-1 text-2xl font-bold text-[#1F451A]">{{ $totalPlants }}</p>
            </div>
            <div class="p-4 rounded-xl border border-stone-200 bg-[#FAFAF8]">
                <p class="text-xs font-medium text-stone-500">Pengingat Jatuh Tempo</p>
                <p class="mt-1 text-2xl font-bold text-[#1F451A]">{{ $dueReminders->count() }}</p>
            </div>
            <div class="p-4 rounded-xl border border-stone-200 bg-[#FAFAF8]">
                <p class="text-xs font-medium text-stone-500">Selesai Panen</p>
                <p class="mt-1 text-2xl font-bold text-[#1F451A]">{{ $harvestedCount }}</p>
            </div>
        </div>
    </div>

    {{-- Widget Pengingat Hari Ini --}}
    <div class="rounded-2xl border border-stone-200 bg-white p-6">
        <h2 class="text-base font-bold text-[#1E241E] mb-4">Pengingat Perawatan Jatuh Tempo</h2>

        @if ($dueReminders->isEmpty())
            <div class="p-6 rounded-xl border border-dashed border-stone-300 bg-[#FAFAF8] text-center text-sm text-stone-600">
                Tidak ada pengingat penyiraman yang jatuh tempo hari ini.
            </div>
        @else
            <div class="space-y-3">
                @foreach ($dueReminders as $reminder)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-xl border border-stone-200 bg-[#FAFAF8]">
                        <div>
                            <p class="text-sm font-semibold text-[#1E241E]">
                                {{ $reminder->userPlant->custom_name }}
                                <span class="text-xs font-normal text-stone-500">({{ $reminder->userPlant->plant->name }})</span>
                            </p>
                            <p class="mt-0.5 text-xs text-stone-600">{{ $reminder->message }}</p>
                            <p class="mt-1 text-xs text-[#4C8220] font-medium">
                                Jadwal: {{ $reminder->reminder_date->format('d M Y') }}
                            </p>
                        </div>
                        <a href="{{ route('user-plants.show', $reminder->userPlant) }}" class="inline-flex items-center justify-center min-h-[38px] px-4 py-1.5 rounded-lg border border-[#1F451A] text-[#1F451A] hover:bg-[#1F451A] hover:text-white text-xs font-semibold transition-colors">
                            Buka Detail Tanaman
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Daftar Tanaman Terbaru --}}
    <div class="rounded-2xl border border-stone-200 bg-white p-6">
        <div class="flex items-center justify-between gap-4 mb-4">
            <h2 class="text-base font-bold text-[#1E241E]">Tanaman Saya Terbaru</h2>
            <a href="{{ route('user-plants.index') }}" class="text-xs font-semibold text-[#1F451A] hover:text-[#4C8220] underline underline-offset-4">
                Lihat Semua
            </a>
        </div>

        @if ($myPlants->isEmpty())
            <div class="p-6 rounded-xl border border-dashed border-stone-300 bg-[#FAFAF8] text-center text-sm text-stone-600">
                Anda belum mendaftarkan tanaman. Pilih varietas dari Katalog Tanaman untuk memulai.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($myPlants as $item)
                    <a href="{{ route('user-plants.show', $item) }}" class="block p-4 rounded-xl border border-stone-200 bg-[#FAFAF8] hover:border-[#1F451A] transition-colors">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="font-medium text-[#4C8220]">{{ $item->plant->category?->name }}</span>
                            <span class="px-2 py-0.5 rounded-md bg-white border border-stone-200 text-stone-700 font-medium">{{ $item->status }}</span>
                        </div>
                        <p class="mt-2 text-base font-bold text-[#1E241E]">{{ $item->custom_name }}</p>
                        <p class="text-xs text-stone-500">{{ $item->plant->name }} ({{ $item->planting_medium }})</p>
                        <p class="mt-3 text-xs text-stone-600">
                            Siram berikutnya: <span class="font-semibold text-[#1F451A]">{{ $item->next_watering?->format('d M Y') ?? '-' }}</span>
                        </p>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
