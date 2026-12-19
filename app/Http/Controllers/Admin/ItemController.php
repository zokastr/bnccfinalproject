<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

/**
 * CRUD barang (khusus admin).
 */
class ItemController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::with('category')
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%' . $request->q . '%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.items.index', [
            'items' => $items,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.items.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(ItemRequest $request)
    {
        $data = Arr::only($request->validated(), ['category_id', 'name', 'price', 'stock']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('items', 'public');
        }

        Item::create($data);

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Item $item)
    {
        return view('admin.items.edit', [
            'item' => $item,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(ItemRequest $request, Item $item)
    {
        $data = Arr::only($request->validated(), ['category_id', 'name', 'price', 'stock']);

        if ($request->hasFile('photo')) {
            $this->deletePhoto($item);
            $data['photo'] = $request->file('photo')->store('items', 'public');
        } elseif ($request->boolean('remove_photo')) {
            $this->deletePhoto($item);
            $data['photo'] = null;
        }

        $item->update($data);

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        $this->deletePhoto($item);
        $item->delete();

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'Barang berhasil dihapus.');
    }

    private function deletePhoto(Item $item): void
    {
        if ($item->photo) {
            Storage::disk('public')->delete($item->photo);
        }
    }
}
