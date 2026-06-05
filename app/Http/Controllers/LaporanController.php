<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function bulanan(Request $request)
    {
        $bulan = $request->input('bulan', now()->format('m'));
        $tahun = $request->input('tahun', now()->format('Y'));

        $data = DB::table('borrows')
            ->leftJoin('users', 'borrows.user_id', '=', 'users.id')
            ->leftJoin('borrow_items', 'borrows.id', '=', 'borrow_items.borrow_id')
            ->leftJoin('items', 'borrow_items.item_id', '=', 'items.id')
            ->select(
                'borrows.id as borrow_id',
                'users.name as user_name',
                'items.name as item_name',
                'borrow_items.amount',
                'borrow_items.condition',
                'borrows.status',
                'borrows.borrowed_at',
                'borrows.returned_at',
                'borrows.created_at'
            )
            ->whereMonth('borrows.created_at', $bulan)
            ->whereYear('borrows.created_at', $tahun)
            ->orderBy('borrows.created_at', 'desc')
            ->get()
            ->groupBy('borrow_id');

        if ($request->has('export') && $request->export === 'pdf') {
            $pdf = Pdf::loadView('laporan.pdf-bulanan', compact('data', 'bulan', 'tahun'));
            return $pdf->download("laporan-bulanan-{$bulan}-{$tahun}.pdf");
        }

        return view('laporan.rekap-bulanan', compact('data', 'bulan', 'tahun'));
    }

    public function tahunan(Request $request)
    {
        $tahun = $request->input('tahun', now()->format('Y'));

        $data = DB::table('borrows')
            ->leftJoin('users', 'borrows.user_id', '=', 'users.id')
            ->leftJoin('borrow_items', 'borrows.id', '=', 'borrow_items.borrow_id')
            ->leftJoin('items', 'borrow_items.item_id', '=', 'items.id')
            ->select(
                'borrows.id as borrow_id',
                'users.name as user_name',
                'items.name as item_name',
                'borrow_items.amount',
                'borrow_items.condition',
                'borrows.status',
                'borrows.borrowed_at',
                'borrows.returned_at',
                'borrows.created_at'
            )
            ->whereYear('borrows.created_at', $tahun)
            ->orderBy('borrows.created_at', 'desc')
            ->get()
            ->groupBy('borrow_id');

        if ($request->has('export') && $request->export === 'pdf') {
            $pdf = Pdf::loadView('laporan.pdf-tahunan', compact('data', 'tahun'));
            return $pdf->download("laporan-tahunan-{$tahun}.pdf");
        }

        return view('laporan.rekap-tahunan', compact('data', 'tahun'));
    }
}
