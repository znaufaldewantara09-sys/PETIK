{{-- Halaman daftar seluruh tanaman budidaya milik siswa yang sedang login --}}
@extends('layouts.user')

@section('title', 'Tanaman Saya PETIK')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#1E241E]">Tanaman Saya</h1>
            <p class="mt-1 text-sm text-stone-600">Daftar seluruh pot tanaman budidaya yang sedang Anda pantau.</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold">
            Tambah Tanaman
        </a>
    </div>

    @if (session('success'))
        <div role="status" class="p-3.5 rounded-lg bg-[#F2F5EE] border border-[#5B9A28] text-sm text-[#1F451A] font-medium">
            {{ session('success') }}
        </div>
    @endif

    {{-- Daftar kartu tanaman aktif milik siswa beserta jadwal siram dan estimasi panen --}}
    @if ($userPlants->isEmpty())
        <div class="p-8 rounded-xl border border-dashed border-stone-300 bg-white text-center text-sm text-stone-600">
            Anda belum memiliki tanaman terdaftar. Buka Katalog Tanaman untuk mulai menanam.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach ($userPlants as $item)
                <article class="rounded-xl border border-stone-200 bg-white p-5 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="font-medium text-[#4C8220]">{{ $item->plant->category?->name }}</span>
                            <span class="px-2 py-0.5 rounded-md bg-stone-100 text-stone-700 font-medium">{{ $item->status }}</span>
                        </div>
                        <h2 class="mt-2 text-lg font-bold text-[#1E241E]">{{ $item->custom_name }}</h2>
                        <p class="text-xs text-stone-500">{{ $item->plant->name }} ({{ $item->planting_medium }})</p>

                        <dl class="mt-4 pt-3 border-t border-stone-100 space-y-1.5 text-xs text-stone-600">
                            <div class="flex justify-between">
                                <dt>Mulai Tanam</dt>
                                <dd class="font-semibold text-stone-800">{{ $item->planting_date->format('d M Y') }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt>Siram Berikutnya</dt>
                                <dd class="font-semibold text-[#1F451A]">{{ $item->next_watering?->format('d M Y') ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt>Estimasi Panen</dt>
                                <dd class="font-semibold text-stone-800">{{ $item->estimated_harvest->format('d M Y') }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-5 flex items-center gap-2">
                        <a href="{{ route('user-plants.show', $item) }}" class="flex-1 min-h-[40px] inline-flex items-center justify-center px-3 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-xs font-semibold">
                            Detail Monitoring
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    @if ($userPlants->hasPages())
        <div class="pt-2">{{ $userPlants->links() }}</div>
    @endif
</div>
@endsection
