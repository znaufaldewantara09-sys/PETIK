{{-- Halaman Dashboard utama Admin / Guru dengan ringkasan statistik database --}}
@extends('layouts.admin')

@section('title', 'Dashboard Admin PETIK')

@section('content')
<div class="space-y-6">
    <div class="rounded-2xl border border-stone-200 bg-white p-6 sm:p-8">
        <p class="text-xs font-semibold text-[#4C8220]">Panel Admin / Guru</p>
        <h1 class="mt-1 text-2xl font-bold text-[#1E241E]">
            Selamat datang, {{ auth()->user()->name }}
        </h1>
        <p class="mt-1 text-sm text-stone-600">
            Kelola data master tanaman sekolah dan pantau aktivitas budidaya siswa dari panel ini.
        </p>

        {{-- Grid 4 kartu ringkasan statistik langsung dari database --}}
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-5 rounded-xl border border-stone-200 bg-[#FAFAF8]">
                <p class="text-xs font-medium text-stone-500">Total Kategori Tanaman</p>
                <p class="mt-1 text-3xl font-bold text-[#1F451A]">{{ $categoryCount }}</p>
                <a href="{{ route('admin.categories.index') }}" class="mt-3 inline-block text-xs font-semibold text-[#1F451A] hover:text-[#4C8220] underline underline-offset-4">
                    Kelola Kategori
                </a>
            </div>

            <div class="p-5 rounded-xl border border-stone-200 bg-[#FAFAF8]">
                <p class="text-xs font-medium text-stone-500">Total Varietas Tanaman</p>
                <p class="mt-1 text-3xl font-bold text-[#1F451A]">{{ $plantCount }}</p>
                <a href="{{ route('admin.plants.index') }}" class="mt-3 inline-block text-xs font-semibold text-[#1F451A] hover:text-[#4C8220] underline underline-offset-4">
                    Kelola Varietas
                </a>
            </div>

            <div class="p-5 rounded-xl border border-stone-200 bg-[#FAFAF8]">
                <p class="text-xs font-medium text-stone-500">Bahan Stok Menipis</p>
                <p class="mt-1 text-3xl font-bold {{ $lowStockCount > 0 ? 'text-red-700' : 'text-[#1F451A]' }}">{{ $lowStockCount }}</p>
                <a href="{{ route('admin.supplies.index') }}" class="mt-3 inline-block text-xs font-semibold text-[#1F451A] hover:text-[#4C8220] underline underline-offset-4">
                    Kelola Inventaris
                </a>
            </div>

            <div class="p-5 rounded-xl border border-stone-200 bg-[#FAFAF8]">
                <p class="text-xs font-medium text-stone-500">Akun Siswa Terdaftar</p>
                <p class="mt-1 text-3xl font-bold text-[#1F451A]">{{ $studentCount }}</p>
                <p class="mt-3 text-xs text-stone-500">Data diambil langsung dari tabel users.</p>
            </div>
        </div>
    </div>
</div>
@endsection
