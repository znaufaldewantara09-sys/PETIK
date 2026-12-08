<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlantSupply;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlantSupplyController extends Controller
{
    // Menampilkan daftar inventaris bahan budidaya beserta jumlah stok menipis
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = $request->query('category');

        $supplies = PlantSupply::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->when($category, function ($query) use ($category) {
                $query->where('category', $category);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        // Hitung jumlah bahan yang stoknya di bawah batas minimum untuk ditampilkan sebagai alert
        $lowStockCount = PlantSupply::whereColumn('stock_qty', '<', 'min_stock')->count();

        return view('admin.supplies.index', compact('supplies', 'lowStockCount', 'search', 'category'));
    }

    public function create(): View
    {
        return view('admin.supplies.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSupply($request);
        PlantSupply::create($validated);

        return redirect()
            ->route('admin.supplies.index')
            ->with('success', 'Bahan inventaris berhasil ditambahkan.');
    }

    public function edit(PlantSupply $supply): View
    {
        return view('admin.supplies.edit', compact('supply'));
    }

    public function update(Request $request, PlantSupply $supply): RedirectResponse
    {
        $validated = $this->validateSupply($request, $supply->id);
        $supply->update($validated);

        return redirect()
            ->route('admin.supplies.index')
            ->with('success', 'Data bahan inventaris berhasil diperbarui.');
    }

    // Menambah stok bahan yang sudah ada (restock gudang)
    public function restock(Request $request, PlantSupply $supply): RedirectResponse
    {
        $validated = $request->validate([
            'add_qty' => ['required', 'numeric', 'min:0.01'],
        ], [
            'add_qty.required' => 'Jumlah restock wajib diisi.',
            'add_qty.min' => 'Jumlah restock minimal 0.01.',
        ]);

        $supply->increment('stock_qty', $validated['add_qty']);

        return back()->with('success', "Stok {$supply->name} berhasil ditambah {$validated['add_qty']} {$supply->unit}.");
    }

    // Menghapus bahan jika belum pernah dipakai dalam catatan perawatan
    public function destroy(PlantSupply $supply): RedirectResponse
    {
        if ($supply->supplyUsages()->exists()) {
            return back()->with('error', 'Bahan tidak dapat dihapus karena sudah memiliki riwayat pemakaian.');
        }

        $supply->delete();

        return redirect()
            ->route('admin.supplies.index')
            ->with('success', 'Bahan inventaris berhasil dihapus.');
    }

    private function validateSupply(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = 'unique:plant_supplies,name' . ($ignoreId ? ',' . $ignoreId : '');

        return $request->validate([
            'name' => ['required', 'string', 'max:255', $uniqueRule],
            'category' => ['required', 'in:Pupuk,Pestisida,Media Tanam,Bibit,Alat'],
            'unit' => ['required', 'string', 'max:50'],
            'stock_qty' => ['required', 'numeric', 'min:0'],
            'min_stock' => ['required', 'numeric', 'min:0'],
            'price_per_unit' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama bahan wajib diisi.',
            'name.unique' => 'Nama bahan ini sudah ada.',
            'category.in' => 'Kategori bahan tidak valid.',
            'unit.required' => 'Satuan wajib diisi.',
            'stock_qty.required' => 'Stok awal wajib diisi.',
            'min_stock.required' => 'Batas minimum stok wajib diisi.',
        ]);
    }
}
