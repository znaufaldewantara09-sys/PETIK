{{-- Partial form bersama untuk tambah dan edit varietas tanaman agar tidak duplikat --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="category_id" class="block text-xs font-semibold text-stone-700 mb-1.5">
            Kategori Tanaman
        </label>
        <select
            id="category_id"
            name="category_id"
            required
            class="w-full min-h-[42px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]"
        >
            <option value="">Pilih kategori</option>
            {{-- @foreach melooping data $categories dari controller untuk isi dropdown --}}
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ (string) old('category_id', $plant->category_id ?? '') === (string) $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        {{-- @error menampilkan pesan kesalahan validasi jika kategori belum dipilih --}}
        @error('category_id')
            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="name" class="block text-xs font-semibold text-stone-700 mb-1.5">
            Nama Varietas
        </label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $plant->name ?? '') }}"
            required
            minlength="2"
            maxlength="255"
            placeholder="Contoh: Tomat Cherry"
            class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]"
        >
        @error('name')
            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div>
        <label for="water_interval" class="block text-xs font-semibold text-stone-700 mb-1.5">
            Interval Siram (hari)
        </label>
        <input
            type="number"
            id="water_interval"
            name="water_interval"
            value="{{ old('water_interval', $plant->water_interval ?? 1) }}"
            required
            min="1"
            max="30"
            class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]"
        >
        @error('water_interval')
            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="harvest_days" class="block text-xs font-semibold text-stone-700 mb-1.5">
            Estimasi Panen (hari)
        </label>
        <input
            type="number"
            id="harvest_days"
            name="harvest_days"
            value="{{ old('harvest_days', $plant->harvest_days ?? 30) }}"
            required
            min="7"
            max="365"
            class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]"
        >
        @error('harvest_days')
            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="difficulty_level" class="block text-xs font-semibold text-stone-700 mb-1.5">
            Tingkat Kesulitan
        </label>
        <select
            id="difficulty_level"
            name="difficulty_level"
            required
            class="w-full min-h-[42px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]"
        >
            @foreach (['Mudah', 'Sedang', 'Sulit'] as $level)
                <option value="{{ $level }}" {{ old('difficulty_level', $plant->difficulty_level ?? 'Mudah') === $level ? 'selected' : '' }}>
                    {{ $level }}
                </option>
            @endforeach
        </select>
        @error('difficulty_level')
            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>
</div>

{{-- Partial form bersama untuk tambah dan edit varietas tanaman agar tidak duplikat --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="light_requirement" class="block text-xs font-semibold text-stone-700 mb-1.5">
            Kebutuhan Cahaya
        </label>
        <input
            type="text"
            id="light_requirement"
            name="light_requirement"
            value="{{ old('light_requirement', $plant->light_requirement ?? '') }}"
            required
            maxlength="255"
            placeholder="Contoh: Sinar matahari penuh"
            class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]"
        >
        @error('light_requirement')
            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="temperature" class="block text-xs font-semibold text-stone-700 mb-1.5">
            Rentang Suhu Ideal (opsional)
        </label>
        <input
            type="text"
            id="temperature"
            name="temperature"
            value="{{ old('temperature', $plant->temperature ?? '') }}"
            maxlength="100"
            placeholder="Contoh: 22 - 30 C"
            class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]"
        >
        @error('temperature')
            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>
</div>

<div>
    <label for="description" class="block text-xs font-semibold text-stone-700 mb-1.5">
        Deskripsi &amp; Panduan Singkat
    </label>
    <textarea
        id="description"
        name="description"
        rows="3"
        required
        placeholder="Jelaskan karakteristik tanaman ini..."
        class="w-full px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]"
    >{{ old('description', $plant->description ?? '') }}</textarea>
    @error('description')
        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="image" class="block text-xs font-semibold text-stone-700 mb-1.5">
        Foto Referensi Tanaman (opsional, maks 2 MB)
    </label>
    {{-- @if (!empty($plant?->image)) menampilkan preview foto lama jika sedang mode edit dan sudah ada foto --}}
    @if (!empty($plant?->image))
        <div class="mb-2.5">
            {{-- asset('storage/...') mengarah ke folder public/storage yang terhubung lewat php artisan storage:link --}}
            <img src="{{ asset('storage/' . $plant->image) }}" alt="{{ $plant->name }}" width="96" height="96" class="w-24 h-24 rounded-lg object-cover border border-stone-200">
        </div>
    @endif
    <input
        type="file"
        id="image"
        name="image"
        accept="image/jpeg,image/png,image/jpg,image/webp"
        class="block w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border file:border-stone-300 file:bg-white file:text-xs file:font-semibold file:text-stone-800 hover:file:bg-stone-50"
    >
    @error('image')
        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
    @enderror
</div>
