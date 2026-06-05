<?php

namespace App\Http\Controllers;

use App\Models\StockLog;
use Illuminate\Http\Request;

class StockLogController extends Controller
{
    public function stockIn(Request $request)
    {
        $logs = StockLog::with('item')
            ->where('type', 'in')
            ->latest()
            ->paginate(10);

        return view('stock_logs.stock_in', compact('logs'));
    }

    public function stockOut(Request $request)
    {
        $logs = StockLog::with('item')
            ->where('type', 'out')
            ->latest()
            ->paginate(10);

        return view('stock_logs.stock_out', compact('logs'));
    }
}
