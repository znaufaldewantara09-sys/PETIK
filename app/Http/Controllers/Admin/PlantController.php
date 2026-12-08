<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plant;
use App\Models\PlantCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PlantController extends Controller
{
    // [READ + EAGER LOADING] Menampilkan daftar varietas tanaman dengan relasi kategori
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');

        // Plant::with('category') = Eager Loading untuk mencegah N+1 query saat melooping nama kategori
        $plants = Plant::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $categories = PlantCategory::orderBy('name')->get();

        return view('admin.plants.index', compact('plants', 'categories', 'search', 'categoryId'));
    }

    // Menampilkan form tambah varietas tanaman baru
    public function create(): View
    {
        $categories = PlantCategory::orderBy('name')->get();

        return view('admin.plants.create', compact('categories'));
    }

    // Menyimpan varietas tanaman baru beserta upload foto jika ada
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePlant($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('plants', 'public');
        }

        Plant::create($validated);

        return redirect()
            ->route('admin.plants.index')
            ->with('success', 'Varietas tanaman berhasil ditambahkan.');
    }

    // Menampilkan form ubah varietas tanaman
    public function edit(Plant $plant): View
    {
        $categories = PlantCategory::orderBy('name')->get();

        return view('admin.plants.edit', compact('plant', 'categories'));
    }

    // Memperbarui data varietas tanaman dan mengganti foto lama jika diunggah foto baru
    public function update(Request $request, Plant $plant): RedirectResponse
    {
        $validated = $this->validatePlant($request);

        if ($request->hasFile('image')) {
            if ($plant->image) {
                Storage::disk('public')->delete($plant->image);
            }
            $validated['image'] = $request->file('image')->store('plants', 'public');
        }

        $plant->update($validated);

        return redirect()
            ->route('admin.plants.index')
            ->with('success', 'Varietas tanaman berhasil diperbarui.');
    }

    // Menghapus varietas tanaman jika belum ditanam oleh siswa
    public function destroy(Plant $plant): RedirectResponse
    {
        if ($plant->userPlants()->exists()) {
            return back()->with('error', 'Varietas tidak dapat dihapus karena sedang dibudidayakan siswa.');
        }

        if ($plant->image) {
            Storage::disk('public')->delete($plant->image);
        }

        $plant->delete();

        return redirect()
            ->route('admin.plants.index')
            ->with('success', 'Varietas tanaman berhasil dihapus.');
    }

    // Aturan validasi bersama untuk store dan update agar tidak duplikat
    private function validatePlant(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:plant_categories,id'],
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'description' => ['required', 'string'],
            'water_interval' => ['required', 'integer', 'min:1', 'max:30'],
            'harvest_days' => ['required', 'integer', 'min:7', 'max:365'],
            'light_requirement' => ['required', 'string', 'max:255'],
            'temperature' => ['nullable', 'string', 'max:100'],
            'difficulty_level' => ['required', 'in:Mudah,Sedang,Sulit'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'category_id.required' => 'Kategori tanaman wajib dipilih.',
            'name.required' => 'Nama varietas wajib diisi.',
            'description.required' => 'Deskripsi tanaman wajib diisi.',
            'water_interval.required' => 'Interval penyiraman wajib diisi.',
            'water_interval.min' => 'Interval penyiraman minimal 1 hari.',
            'water_interval.max' => 'Interval penyiraman maksimal 30 hari.',
            'harvest_days.required' => 'Estimasi hari panen wajib diisi.',
            'harvest_days.min' => 'Estimasi panen minimal 7 hari.',
            'light_requirement.required' => 'Kebutuhan cahaya wajib diisi.',
            'difficulty_level.in' => 'Tingkat kesulitan tidak valid.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
        ]);
    }
}
