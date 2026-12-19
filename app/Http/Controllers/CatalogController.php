<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

/**
 * Halaman view barang (katalog) untuk user.
 */
class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::with('category')
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%' . $request->q . '%'))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', [
            'items' => $items,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
