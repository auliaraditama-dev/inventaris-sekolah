<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ItemController extends Controller
{
    // List semua item
    public function index(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');
        $stock = $request->input('stock');

        $items = Item::with('category:id,name')
            ->when($search, fn($q) => $q->where(fn($qq) => $qq->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%")))
            ->when($category, fn($q) => $q->where('category_id', $category))
            ->when($stock === 'safe', fn($q) => $q->where('stock', '>', 5))
            ->when($stock === 'low', fn($q) => $q->whereBetween('stock', [1, 5]))
            ->when($stock === 'empty', fn($q) => $q->where('stock', 0))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::all(['id', 'name']);

        return view('items.index', compact('items', 'categories', 'search', 'category', 'stock'));
    }

    // Form create
    public function create()
    {
        $categories = Category::all(['id', 'name']);
        return view('items.create', compact('categories'));
    }

    // Simpan item baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:100|unique:items,sku',
            'name' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $validated['qr_code'] = (string) Str::uuid();
            $item = Item::create($validated);
            if ($item->stock > 0)
                $this->logStock($item->id, 'in', $item->stock, 'create');
        });

        return redirect()->route('items.index')->with('success', 'Item berhasil ditambahkan');
    }

    // Show detail
    public function show(Item $item)
    {
        $item->load('category:id,name');
        return view('items.show', compact('item'));
    }

    // Form edit
    public function edit(Item $item)
    {
        $categories = Category::all(['id', 'name']);
        return view('items.edit', compact('item', 'categories'));
    }

    // Update item
    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:100|unique:items,sku,' . $item->id,
            'name' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $item) {
            $oldStock = $item->stock;
            $item->update($validated);
            $newStock = (int) $validated['stock'];

            if ($newStock !== $oldStock) {
                $this->logStock($item->id, $newStock > $oldStock ? 'in' : 'out', abs($newStock - $oldStock), 'update');
            }
        });

        return redirect()->route('items.index')->with('success', 'Item berhasil diperbarui');
    }

    // Soft delete
    public function destroy(Item $item)
    {
        DB::transaction(function () use ($item) {
            if ($item->stock > 0)
                $this->logStock($item->id, 'out', $item->stock, 'delete');
            $item->delete();
        });

        return redirect()->route('items.index')->with('success', 'Item berhasil dihapus');
    }

    // Force delete (permanen)
    public function forceDelete($id)
    {
        $item = Item::withTrashed()->findOrFail($id);

        // Cek jika sedang dipinjam
        if ($item->activeBorrows()->exists()) {
            return back()->with('borrowed_error', $item->name);
        }

        $item->forceDelete();

        return redirect()->route('items.trash')->with('success', 'Barang dihapus permanen.');
    }

    // Scan QR
    public function scan($qr)
    {
        $item = Item::where('qr_code', $qr)->firstOrFail();
        return view('borrows.scan', compact('item'));
    }

    // Halaman trash
    public function trash()
    {
        $items = Item::onlyTrashed()->with('category:id,name')->latest('id')->paginate(10);
        return view('items.trash', compact('items'));
    }

    // Restore dari trash
    public function restore($id)
    {
        DB::transaction(function () use ($id) {
            $item = Item::withTrashed()->findOrFail($id);
            $item->restore();
            if ($item->stock > 0)
                $this->logStock($item->id, 'in', $item->stock, 'restore');
        });

        return redirect()->route('items.trash')->with('success', 'Barang berhasil direstore');
    }

    // API search
    public function apiSearch(Request $request)
    {
        $search = $request->input('search');

        $items = Item::select('id', 'name', 'stock')
            ->when($search, fn($q) => $q->where(fn($qq) => $qq->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%")))
            ->latest('id')
            ->limit(20)
            ->get();

        return response()->json($items);
    }

    // Log stock
    private function logStock($itemId, $type, $amount, $reference)
    {
        StockLog::create([
            'item_id' => $itemId,
            'type' => $type,
            'condition' => 'baik',
            'amount' => $amount,
            'reference_type' => $reference,
            'reference_id' => $itemId,
        ]);
    }
}
