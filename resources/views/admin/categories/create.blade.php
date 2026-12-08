{{-- Halaman form tambah kategori tanaman baru --}}
@extends('layouts.admin')

@section('title', 'Tambah Kategori Tanaman')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-5">
        <a href="{{ route('admin.categories.index') }}" class="text-xs font-semibold text-stone-600 hover:text-[#1F451A]">
            Kembali ke Daftar Kategori
        </a>
        <h1 class="mt-2 text-2xl font-bold text-[#1E241E]">Tambah Kategori Tanaman</h1>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white p-6">
        {{-- Form POST menuju route admin.categories.store --}}
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            {{-- @csrf menyisipkan token keamanan CSRF Laravel --}}
            @csrf

            <div>
                <label for="name" class="block text-xs font-semibold text-stone-700 mb-1.5">
                    Nama Kategori
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    minlength="3"
                    maxlength="100"
                    placeholder="Contoh: Sayuran Akar"
                    class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]"
                >
                @error('name')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="icon" class="block text-xs font-semibold text-stone-700 mb-1.5">
                    Kode Ikon (opsional)
                </label>
                <input
                    type="text"
                    id="icon"
                    name="icon"
                    value="{{ old('icon') }}"
                    maxlength="100"
                    placeholder="Contoh: daun, buah, herbal"
                    class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]"
                >
                @error('icon')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-stone-700 mb-1.5">
                    Deskripsi (opsional)
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    maxlength="500"
                    placeholder="Jelaskan karakteristik kelompok tanaman ini..."
                    class="w-full px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]"
                >{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="min-h-[42px] px-5 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold">
                    Simpan Kategori
                </button>
                <a href="{{ route('admin.categories.index') }}" class="min-h-[42px] inline-flex items-center px-4 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-sm font-semibold text-stone-700">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
