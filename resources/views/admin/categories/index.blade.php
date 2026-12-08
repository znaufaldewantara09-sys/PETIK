{{-- Halaman daftar Master Kategori Tanaman (pencarian, tabel, edit, dan hapus) --}}
@extends('layouts.admin')

@section('title', 'Master Kategori Tanaman')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#1E241E]">Master Kategori Tanaman</h1>
                <p class="mt-1 text-sm text-stone-600">
                    Kelompokkan varietas tanaman budidaya sekolah (data master mandiri).
                </p>
            </div>

            <a href="{{ route('admin.categories.create') }}"
                class="inline-flex items-center justify-center min-h-[42px] px-4 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold transition-colors">
                Tambah Kategori
            </a>
        </div>

        {{-- Notifikasi flash sukses atau error setelah aksi CRUD --}}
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

        {{-- Pencarian --}}
        <form action="{{ route('admin.categories.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <label for="search" class="sr-only">Cari kategori tanaman</label>
            <input type="text" id="search" name="search" value="{{ $search }}"
                placeholder="Cari nama atau deskripsi kategori..."
                class="w-full sm:w-72 min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]">
            <button type="submit"
                class="min-h-[42px] px-4 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-sm font-semibold text-stone-800">
                Cari
            </button>
            @if ($search !== '')
                <a href="{{ route('admin.categories.index') }}"
                    class="min-h-[42px] inline-flex items-center px-3 text-xs font-semibold text-stone-600 hover:text-[#1F451A]">
                    Reset
                </a>
            @endif
        </form>

        {{-- Tabel daftar kategori atau empty state jika data kosong --}}
        <div class="rounded-xl border border-stone-200 bg-white overflow-hidden">
            @if ($categories->isEmpty())
                <div class="p-8 text-center">
                    <p class="text-sm font-semibold text-stone-700">Belum ada data kategori tanaman.</p>
                    <p class="mt-1 text-xs text-stone-500">
                        @if ($search !== '')
                            Tidak ditemukan kategori yang cocok dengan kata kunci "{{ $search }}".
                        @else
                            Klik tombol "Tambah Kategori" untuk menambahkan kategori baru.
                        @endif
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#FAFAF8] border-b border-stone-200 text-xs font-semibold text-stone-600">
                            <tr>
                                <th class="px-5 py-3.5 w-12">No</th>
                                <th class="px-5 py-3.5">Nama Kategori</th>
                                <th class="px-5 py-3.5">Deskripsi</th>
                                <th class="px-5 py-3.5">Kode Ikon</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @foreach ($categories as $index => $category)
                                <tr class="hover:bg-stone-50/70">
                                    <td class="px-5 py-3.5 text-stone-500">
                                        {{ $categories->firstItem() + $index }}
                                    </td>
                                    <td class="px-5 py-3.5 font-semibold text-[#1E241E]">
                                        {{ $category->name }}
                                    </td>
                                    <td class="px-5 py-3.5 text-stone-600 max-w-md">
                                        {{ $category->description ?: 'Tidak ada deskripsi' }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span
                                            class="px-2.5 py-1 rounded-md bg-stone-100 text-stone-700 text-xs font-medium">
                                            {{ $category->icon ?: 'umum' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.categories.edit', $category) }}"
                                                class="px-3 py-1.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-xs font-semibold text-stone-800">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.categories.destroy', $category) }}"
                                                method="POST"
                                                onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-xs font-semibold text-red-700">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if ($categories->hasPages())
            <div class="pt-2">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
