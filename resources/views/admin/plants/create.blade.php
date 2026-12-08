{{-- Halaman form tambah varietas tanaman baru (mendukung upload foto) --}}
@extends('layouts.admin')

@section('title', 'Tambah Varietas Tanaman')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-5">
        <a href="{{ route('admin.plants.index') }}" class="text-xs font-semibold text-stone-600 hover:text-[#1F451A]">
            Kembali ke Daftar Varietas
        </a>
        <h1 class="mt-2 text-2xl font-bold text-[#1E241E]">Tambah Varietas Tanaman</h1>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white p-6">
        <form action="{{ route('admin.plants.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            @include('admin.plants._form', ['plant' => null])

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="min-h-[42px] px-5 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold">
                    Simpan Varietas
                </button>
                <a href="{{ route('admin.plants.index') }}" class="min-h-[42px] inline-flex items-center px-4 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-sm font-semibold text-stone-700">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
