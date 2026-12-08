{{-- Partial form bersama untuk tambah dan edit data bahan inventaris --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="name" class="block text-xs font-semibold text-stone-700 mb-1.5">Nama Bahan</label>
        <input type="text" id="name" name="name" value="{{ old('name', $supply->name ?? '') }}" required
            maxlength="255" placeholder="Contoh: Pupuk NPK Mutiara"
            class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]">
        {{-- @error('name') menampilkan pesan error validasi khusus field 'name' dari controller --}}
        @error('name')
            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="category" class="block text-xs font-semibold text-stone-700 mb-1.5">Kategori Bahan</label>
        <select id="category" name="category" required
            class="w-full min-h-[42px] px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]">
            {{-- @foreach melooping daftar enum kategori; ternary 'selected' menandai opsi yang dipilih --}}
            @foreach (['Pupuk', 'Pestisida', 'Media Tanam', 'Bibit', 'Alat'] as $cat)
                <option value="{{ $cat }}" {{-- old('name', $supply->name ?? '') menjaga isi input jika validasi gagal, atau menampilkan data lama saat edit --}}
                    {{ old('category', $supply->category ?? 'Pupuk') === $cat ? 'selected' : '' }}>
                    {{ $cat }}
                </option>
            @endforeach
        </select>
        {{-- @error('category') menampilkan pesan validasi jika kategori tidak valid --}}
        @error('category')
            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
    <div>
        <label for="unit" class="block text-xs font-semibold text-stone-700 mb-1.5">Satuan</label>
        <input type="text" id="unit" name="unit" value="{{ old('unit', $supply->unit ?? '') }}" required
            maxlength="50" placeholder="gram, kg, ml, pcs"
            class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]">
        @error('unit')
            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="stock_qty" class="block text-xs font-semibold text-stone-700 mb-1.5">Stok Saat Ini</label>
        <input type="number" id="stock_qty" name="stock_qty" step="0.01" min="0"
            value="{{ old('stock_qty', $supply->stock_qty ?? 0) }}" required
            class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]">
        @error('stock_qty')
            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="min_stock" class="block text-xs font-semibold text-stone-700 mb-1.5">Batas Minimum</label>
        <input type="number" id="min_stock" name="min_stock" step="0.01" min="0"
            value="{{ old('min_stock', $supply->min_stock ?? 0) }}" required
            class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]">
        @error('min_stock')
            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="price_per_unit" class="block text-xs font-semibold text-stone-700 mb-1.5">Harga / Satuan</label>
        <input type="number" id="price_per_unit" name="price_per_unit" step="0.01" min="0"
            value="{{ old('price_per_unit', $supply->price_per_unit ?? 0) }}"
            class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]">
    </div>
</div>

<div>
    <label for="description" class="block text-xs font-semibold text-stone-700 mb-1.5">Keterangan (opsional)</label>
    <textarea id="description" name="description" rows="3" maxlength="1000"
        placeholder="Aturan pakai atau keterangan penyimpanan..."
        class="w-full px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm text-[#1E241E]">{{ old('description', $supply->description ?? '') }}</textarea>
</div>
