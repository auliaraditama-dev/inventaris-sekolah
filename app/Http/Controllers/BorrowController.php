<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Borrow;
use App\Models\BorrowItem;
use App\Models\Item;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BorrowController extends Controller
{
    // ======= INDEX & FILTER =======
    public function index(Request $request)
    {
        $borrows = Borrow::query()
            ->with(['user:id,name', 'items.item:id,name'])
            ->when(
                Auth::user()->role === 'siswa',
                fn($q) => $q->where('user_id', Auth::id())
            )
            ->when(
                $request->filled('search'),
                fn($q) => $this->applySearch($q, $request->search)
            )
            ->when(
                $request->filled('status'),
                fn($q) => $q->where('status', $request->status)
            )
            ->orderByDesc('borrowed_at')
            ->paginate(10)
            ->withQueryString();

        return view('borrows.index', compact('borrows'));
    }

    // ======= CREATE =======
    public function create(Request $request)
    {
        $items = Item::query()
            ->select('id', 'name', 'stock', 'sku')
            ->when(
                $request->filled('search'),
                fn($q) => $this->searchItems($q, $request->search)
            )
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $selectedItem = $request->filled('item_id')
            ? Item::select('id', 'name', 'stock')->find($request->item_id)
            : null;

        return view('borrows.create', [
            'items' => $items,
            'search' => $request->search,
            'selectedItem' => $selectedItem
        ]);
    }

    // ======= STORE =======
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.amount' => ['required', 'integer', 'min:1'],
            'items.*.condition' => ['required', 'in:baik,rusak'],
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $borrow = Borrow::create([
                    'user_id' => Auth::id(),
                    'borrowed_at' => now(),
                    'status' => 'pending'
                ]);

                foreach ($validated['items'] as $itemData) {
                    $this->processBorrowItem($borrow->id, $itemData);
                }
            });

            return redirect()
                ->route('borrows.index')
                ->with('success', 'Pengajuan berhasil, menunggu approval');

        } catch (\Throwable $e) {
            Log::error('Borrow Error', [
                'message' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return back()->withInput()->with('error', 'Terjadi kesalahan');
        }
    }

    // ======= APPROVE =======
    public function approve(Borrow $borrow)
    {
        if ($borrow->status !== 'pending') {
            return back()->with('error', 'Status tidak valid');
        }

        $borrow->update([
            'status' => 'borrowed',
            'approved_at' => now()
        ]);

        return back()->with('success', 'Disetujui');
    }

    // ======= RETURN =======
    public function returnBorrow(Borrow $borrow)
    {
        if ($borrow->status !== 'borrowed') {
            return back()->with('error', 'Barang tidak dalam status dipinjam');
        }

        DB::transaction(function () use ($borrow) {
            $borrow->loadMissing('items.item');

            foreach ($borrow->items as $borrowItem) {
                if (!$borrowItem->item)
                    continue;

                $borrowItem->item->increment('stock', $borrowItem->amount);

                StockLog::create([
                    'item_id' => $borrowItem->item->id,
                    'type' => 'in',
                    'condition' => $borrowItem->condition,
                    'amount' => $borrowItem->amount,
                    'reference_type' => 'return',
                    'reference_id' => $borrow->id
                ]);
            }

            $borrow->update([
                'status' => 'returned',
                'returned_at' => now()
            ]);
        });

        return back()->with('success', 'Barang berhasil dikembalikan');
    }

    // ======= REJECT ========
    public function reject(Borrow $borrow)
    {
        $borrow->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Peminjaman telah ditolak.');
    }

    // ======= SCAN QR =======
    public function scan($qr)
    {
        $item = Item::where('qr_code', $qr)->firstOrFail();

        return redirect()->route('borrows.create', [
            'item_id' => $item->id
        ]);
    }

    // ======= PDF STRUK =======
    public function generatePdf(Borrow $borrow)
    {
        $borrow->loadMissing('user', 'items.item');

        $pdf = Pdf::loadView('borrows.pdf', compact('borrow'));

        return $pdf->download('struk_peminjaman_' . $borrow->id . '.pdf');
    }

    // ======= PRIVATE HELPERS =======
    private function applySearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->whereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%"))
                ->orWhereHas('items.item', fn($q) => $q->where('name', 'like', "%{$search}%"))
                ->orWhere('status', 'like', "%{$search}%");
        });
    }

    private function searchItems($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%");
        });
    }

    private function processBorrowItem(int $borrowId, array $itemData)
    {
        $item = Item::whereKey($itemData['item_id'])->lockForUpdate()->firstOrFail();

        if ($itemData['amount'] > $item->stock) {
            throw new \RuntimeException("Stok {$item->name} tidak cukup");
        }

        $item->decrement('stock', $itemData['amount']);

        BorrowItem::create([
            'borrow_id' => $borrowId,
            'item_id' => $item->id,
            'amount' => $itemData['amount'],
            'condition' => $itemData['condition']
        ]);

        StockLog::create([
            'item_id' => $item->id,
            'type' => 'out',
            'condition' => $itemData['condition'],
            'amount' => $itemData['amount'],
            'reference_type' => 'borrow',
            'reference_id' => $borrowId
        ]);
    }
}
