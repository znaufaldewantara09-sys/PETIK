{{-- Halaman Katalog Varietas Tanaman untuk Siswa (pencarian dan filter kategori) --}}
@extends('layouts.user')

@section('title', 'Katalog Tanaman PETIK')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-[#1E241E]">Katalog Varietas Tanaman</h1>
        <p class="mt-1 text-sm text-stone-600">
            Pilih varietas tanaman rujukan untuk melihat syarat tumbuh dan mulai menanam.
        </p>
    </div>

    {{-- Pencarian & Filter --}}
    <form action="{{ route('catalog.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
        <label for="search" class="sr-only">Cari varietas</label>
        <input
            type="text"
            id="search"
            name="search"
            value="{{ $search }}"
            placeholder="Cari nama tanaman..."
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
    </form>

    {{-- Grid kartu varietas tanaman dari master data Admin --}}
    @if ($plants->isEmpty())
        <div class="p-8 rounded-xl border border-dashed border-stone-300 bg-white text-center text-sm text-stone-600">
            Tidak ada varietas tanaman yang sesuai dengan pencarian Anda.
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($plants as $plant)
                <article class="flex flex-col rounded-xl border border-stone-200 bg-white overflow-hidden">
                    @if ($plant->image)
                        <img src="{{ asset('storage/' . $plant->image) }}" alt="{{ $plant->name }}" width="480" height="280" class="w-full h-44 object-cover">
                    @else
                        <div class="w-full h-44 bg-[#F2F5EE] flex items-center justify-center text-[#1F451A] font-bold text-lg">
                            {{ $plant->name }}
                        </div>
                    @endif

                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-medium text-[#4C8220]">{{ $plant->category?->name }}</span>
                                <span class="px-2 py-0.5 rounded-md bg-stone-100 text-stone-700 font-medium">{{ $plant->difficulty_level }}</span>
                            </div>
                            <h2 class="mt-2 text-lg font-bold text-[#1E241E]">{{ $plant->name }}</h2>
                            <p class="mt-1 text-xs text-stone-600 line-clamp-2">{{ $plant->description }}</p>

                            <dl class="mt-3 pt-3 border-t border-stone-100 space-y-1 text-xs text-stone-600">
                                <div class="flex justify-between">
                                    <dt>Interval Siram</dt>
                                    <dd class="font-semibold text-stone-800">Tiap {{ $plant->water_interval }} hari</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt>Estimasi Panen</dt>
                                    <dd class="font-semibold text-stone-800">{{ $plant->harvest_days }} hari</dd>
                                </div>
                            </dl>
                        </div>

                        <a href="{{ route('catalog.show', $plant) }}" class="mt-5 w-full min-h-[42px] inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-xs font-semibold transition-colors">
                            Tanam Varietas Ini
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    @if ($plants->hasPages())
        <div class="pt-2">{{ $plants->links() }}</div>
    @endif
</div>
@endsection
