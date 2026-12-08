{{-- Halaman daftar Master Varietas Tanaman lengkap dengan pencarian dan filter kategori --}}
@extends('layouts.admin')

@section('title', 'Master Varietas Tanaman')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#1E241E]">Master Varietas Tanaman</h1>
            <p class="mt-1 text-sm text-stone-600">
                Kelola data rujukan varietas tanaman beserta interval siram, hari panen, dan syarat tumbuhnya.
            </p>
        </div>

        <a href="{{ route('admin.plants.create') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold transition-colors">
            Tambah Varietas
        </a>
    </div>

    {{-- Notifikasi flash setelah simpan, ubah, atau hapus varietas --}}
    @if (session('success'))
        <div role="status" class="p-3.5 rounded-lg bg-[#F2F5EE] border border-[#5B9A28] text-sm text-[#1F451A] font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div role="alert" class="p-3.5 rounded-lg bg-red-50 border border-red-200 text-sm text-red-800 font-medium">
            {{ session('error') }}
        </div>
    @endif

    {{-- Pencarian & Filter Kategori --}}
    <form action="{{ route('admin.plants.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
        <label for="search" class="sr-only">Cari varietas tanaman</label>
        <input
            type="text"
            id="search"
            name="search"
            value="{{ $search }}"
            placeholder="Cari nama atau deskripsi tanaman..."
            class="w-full sm:w-64 min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]"
        >

        <label for="category_id" class="sr-only">Filter kategori</label>
        <select
            id="category_id"
            name="category_id"
            class="w-full sm:w-48 min-h-[42px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]"
        >
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="min-h-[42px] px-4 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-sm font-semibold text-stone-800">
            Filter
        </button>

        @if ($search !== '' || $categoryId)
            <a href="{{ route('admin.plants.index') }}" class="min-h-[42px] inline-flex items-center px-3 text-xs font-semibold text-stone-600 hover:text-[#1F451A]">
                Reset
            </a>
        @endif
    </form>

    {{-- Tabel daftar varietas beserta foto thumbnail, relasi kategori, dan aksi --}}
    <div class="rounded-xl border border-stone-200 bg-white overflow-hidden">
        @if ($plants->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm font-semibold text-stone-700">Belum ada data varietas tanaman.</p>
                <p class="mt-1 text-xs text-stone-500">
                    @if ($search !== '' || $categoryId)
                        Tidak ditemukan varietas yang sesuai dengan pencarian atau filter Anda.
                    @else
                        Klik tombol "Tambah Varietas" untuk menambahkan data tanaman baru.
                    @endif
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#FAFAF8] border-b border-stone-200 text-xs font-semibold text-stone-600">
                        <tr>
                            <th class="px-5 py-3.5">Varietas</th>
                            <th class="px-5 py-3.5">Kategori</th>
                            <th class="px-5 py-3.5">Siram / Panen</th>
                            <th class="px-5 py-3.5">Kesulitan</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @foreach ($plants as $plant)
                            <tr class="hover:bg-stone-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        @if ($plant->image)
                                            <img src="{{ asset('storage/' . $plant->image) }}" alt="{{ $plant->name }}" width="44" height="44" class="w-11 h-11 rounded-lg object-cover border border-stone-200 shrink-0">
                                        @else
                                            <div class="w-11 h-11 rounded-lg bg-[#F2F5EE] text-[#1F451A] text-xs font-bold flex items-center justify-center shrink-0" aria-hidden="true">
                                                {{ strtoupper(mb_substr($plant->name, 0, 2)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-semibold text-[#1E241E]">{{ $plant->name }}</p>
                                            <p class="text-xs text-stone-500 line-clamp-1 max-w-xs">{{ $plant->light_requirement }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-stone-700">
                                    {{ $plant->category?->name ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-xs text-stone-700">
                                    <span class="block font-semibold text-[#1F451A]">Tiap {{ $plant->water_interval }} hari</span>
                                    <span class="text-stone-500">Panen {{ $plant->harvest_days }} hari</span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-1 rounded-md bg-stone-100 text-stone-700 text-xs font-medium">
                                        {{ $plant->difficulty_level }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.plants.edit', $plant) }}" class="px-3 py-1.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-xs font-semibold text-stone-800">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.plants.destroy', $plant) }}" method="POST" onsubmit="return confirm('Hapus varietas {{ $plant->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-xs font-semibold text-red-700">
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

    @if ($plants->hasPages())
        <div class="pt-2">
            {{ $plants->links() }}
        </div>
    @endif
</div>
@endsection
