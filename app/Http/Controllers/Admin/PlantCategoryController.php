<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlantCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlantCategoryController extends Controller
{
    // [CRUD MASTER] Menampilkan daftar kategori tanaman dengan fitur pencarian dan pagination
    public function index(Request $request): View
    {
        // Ambil kata kunci pencarian dari query URL (?search=...)
        $search = trim((string) $request->query('search', ''));

        // Query langsung ke model PlantCategory (tabel mandiri tanpa relasi FK)
        $categories = PlantCategory::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'search'));
    }

    // Menampilkan form tambah kategori baru
    public function create(): View
    {
        return view('admin.categories.create');
    }

    // Menyimpan kategori tanaman baru ke database
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100', 'unique:plant_categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:100'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.min' => 'Nama kategori minimal 3 karakter.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'name.unique' => 'Nama kategori ini sudah ada.',
        ]);

        PlantCategory::create($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori tanaman berhasil ditambahkan.');
    }

    // Menampilkan form ubah data kategori
    public function edit(PlantCategory $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    // Memperbarui data kategori yang dipilih
    public function update(Request $request, PlantCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            // Abaikan id kategori saat ini agar tidak bentrok dengan aturan unique
            'name' => ['required', 'string', 'min:3', 'max:100', 'unique:plant_categories,name,' . $category->id],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:100'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.min' => 'Nama kategori minimal 3 karakter.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'name.unique' => 'Nama kategori ini sudah ada.',
        ]);

        $category->update($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori tanaman berhasil diperbarui.');
    }

    // [DELETE] Menghapus kategori, namun ditolak jika masih dipakai oleh data tanaman
    public function destroy(PlantCategory $category): RedirectResponse
    {
        // Cek relasi hasMany ke tabel plants agar data varietas tidak kehilangan kategorinya
        if ($category->plants()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih dipakai oleh data tanaman.');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori tanaman berhasil dihapus.');
    }
}
