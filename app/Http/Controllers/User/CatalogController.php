<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Plant;
use App\Models\PlantCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    // [READ] Menampilkan katalog varietas tanaman rujukan untuk siswa
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');

        $plants = Plant::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        $categories = PlantCategory::orderBy('name')->get();

        return view('user.catalog.index', compact('plants', 'categories', 'search', 'categoryId'));
    }

    // Menampilkan detail syarat tumbuh varietas beserta form registrasi tanam
    public function show(Plant $plant): View
    {
        $plant->load('category');

        return view('user.catalog.show', compact('plant'));
    }
}
