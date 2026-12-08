{{-- Halaman daftar Inventaris Bahan Budidaya Admin beserta alert stok menipis dan restock cepat --}}
@extends('layouts.admin')

@section('title', 'Inventaris Bahan Budidaya')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#1E241E]">Inventaris Bahan Budidaya</h1>
            <p class="mt-1 text-sm text-stone-600">
                Kelola stok pupuk, pestisida, media tanam, bibit, dan alat praktik kebun sekolah.
            </p>
        </div>

        <a href="{{ route('admin.supplies.create') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold transition-colors">
            Tambah Bahan
        </a>
    </div>

    {{-- Alert otomatis jika ada bahan dengan stok di bawah batas minimum --}}
    @if ($lowStockCount > 0)
        <div role="alert" class="p-4 rounded-xl bg-amber-50 border border-amber-300 text-sm text-amber-900">
            <strong>Perhatian:</strong> Terdapat {{ $lowStockCount }} bahan dengan stok di bawah batas minimum. Segera lakukan restock.
        </div>
    @endif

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

    {{-- Pencarian & Filter --}}
    <form action="{{ route('admin.supplies.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
        <label for="search" class="sr-only">Cari bahan</label>
        <input
            type="text"
            id="search"
            name="search"
            value="{{ $search }}"
            placeholder="Cari nama bahan..."
            class="w-full sm:w-64 min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]"
        >

        <label for="category" class="sr-only">Filter kategori bahan</label>
        <select
            id="category"
            name="category"
            class="w-full sm:w-48 min-h-[42px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]"
        >
            <option value="">Semua Kategori</option>
            @foreach (['Pupuk', 'Pestisida', 'Media Tanam', 'Bibit', 'Alat'] as $cat)
                <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>

        <button type="submit" class="min-h-[42px] px-4 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-sm font-semibold text-stone-800">
            Filter
        </button>

        @if ($search !== '' || $category)
            <a href="{{ route('admin.supplies.index') }}" class="min-h-[42px] inline-flex items-center px-3 text-xs font-semibold text-stone-600 hover:text-[#1F451A]">
                Reset
            </a>
        @endif
    </form>

    {{-- Tabel inventaris bahan dilengkapi form restock cepat per baris --}}
    <div class="rounded-xl border border-stone-200 bg-white overflow-hidden">
        @if ($supplies->isEmpty())
            <div class="p-8 text-center text-sm text-stone-600">
                Belum ada data bahan inventaris.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#FAFAF8] border-b border-stone-200 text-xs font-semibold text-stone-600">
                        <tr>
                            <th class="px-5 py-3.5">Nama Bahan</th>
                            <th class="px-5 py-3.5">Kategori</th>
                            <th class="px-5 py-3.5">Stok Saat Ini</th>
                            <th class="px-5 py-3.5">Restock Cepat</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @foreach ($supplies as $supply)
                            @php $isLow = $supply->stock_qty < $supply->min_stock; @endphp
                            <tr class="hover:bg-stone-50/70">
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-[#1E241E]">{{ $supply->name }}</p>
                                    <p class="text-xs text-stone-500">Min. stok: {{ number_format((float) $supply->min_stock, 2) }} {{ $supply->unit }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-stone-700">{{ $supply->category }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="font-bold {{ $isLow ? 'text-red-700' : 'text-[#1F451A]' }}">
                                        {{ number_format((float) $supply->stock_qty, 2) }} {{ $supply->unit }}
                                    </span>
                                    @if ($isLow)
                                        <span class="ml-1.5 px-2 py-0.5 rounded bg-red-100 text-red-800 text-[11px] font-semibold">Menipis</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <form action="{{ route('admin.supplies.restock', $supply) }}" method="POST" class="inline-flex items-center gap-1.5">
                                        @csrf
                                        <label for="restock_{{ $supply->id }}" class="sr-only">Jumlah tambah stok {{ $supply->name }}</label>
                                        <input
                                            type="number"
                                            id="restock_{{ $supply->id }}"
                                            name="add_qty"
                                            step="0.01"
                                            min="0.01"
                                            required
                                            placeholder="+ jumlah"
                                            class="w-24 px-2.5 py-1.5 rounded-lg border border-stone-300 text-xs"
                                        >
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-[#F2F5EE] hover:bg-[#1F451A] hover:text-white text-[#1F451A] text-xs font-semibold transition-colors">
                                            Tambah
                                        </button>
                                    </form>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.supplies.edit', $supply) }}" class="px-3 py-1.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-xs font-semibold text-stone-800">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.supplies.destroy', $supply) }}" method="POST" onsubmit="return confirm('Hapus bahan {{ $supply->name }}?')">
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

    @if ($supplies->hasPages())
        <div class="pt-2">{{ $supplies->links() }}</div>
    @endif
</div>
@endsection
