{{-- Halaman form ubah data bahan inventaris --}}
@extends('layouts.admin')

@section('title', 'Edit Bahan Inventaris')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-5">
        <a href="{{ route('admin.supplies.index') }}" class="text-xs font-semibold text-stone-600 hover:text-[#1F451A]">
            Kembali ke Inventaris Bahan
        </a>
        <h1 class="mt-2 text-2xl font-bold text-[#1E241E]">Edit Bahan Inventaris</h1>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white p-6">
        {{-- Form HTML hanya mendukung GET/POST, jadi @method('PUT') dipakai untuk spoofing method PUT --}}
        <form action="{{ route('admin.supplies.update', $supply) }}" method="POST" class="space-y-4">
            {{-- @csrf token keamanan form --}}
            @csrf
            {{-- @method('PUT') memberi tahu Laravel bahwa request ini ditujukan ke route PUT/update --}}
            @method('PUT')
            {{-- @include memanggil partial _form.blade.php dengan membawa data $supply yang sedang diedit --}}
            @include('admin.supplies._form', ['supply' => $supply])

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="min-h-[42px] px-5 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-sm font-semibold">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.supplies.index') }}" class="min-h-[42px] inline-flex items-center px-4 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-sm font-semibold text-stone-700">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
