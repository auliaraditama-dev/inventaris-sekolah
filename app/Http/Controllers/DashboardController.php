<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Borrow;
use App\Models\User;
use App\Models\StockLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        [$start, $end] = $this->resolveDateRange($request);
        $dates = $this->generateDates($start, $end);
        [$stockIn, $stockOut] = $this->getStockChart($start, $end, $dates);

        $activities = StockLog::with('item')
            ->latest()
            ->take(8)
            ->get();

        return match ($user->role) {
            'admin' => view('dashboard.admin', $this->adminData($dates, $stockIn, $stockOut, $activities)),
            'staff' => view('dashboard.staff', $this->staffData($dates, $stockIn, $stockOut, $activities)),
            'siswa' => view('dashboard.siswa', $this->siswaData($user)),
        };
    }

    private function resolveDateRange(Request $request)
    {
        if ($request->start && $request->end) {
            return [
                Carbon::parse($request->start)->startOfDay(),
                Carbon::parse($request->end)->endOfDay()
            ];
        }

        $range = $request->range ?? 'week_now';

        return match ($range) {
            'month_prev' => [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()],
            'month_now' => [now()->startOfMonth(), now()->endOfMonth()],
            'month_next' => [now()->addMonth()->startOfMonth(), now()->addMonth()->endOfMonth()],
            'week_prev' => [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()],
            'week_now' => [now()->startOfWeek(), now()->endOfWeek()],
            'week_next' => [now()->addWeek()->startOfWeek(), now()->addWeek()->endOfWeek()],
            '7' => [now()->subDays(6), now()],
            '14' => [now()->subDays(13), now()],
            '30' => [now()->subDays(29), now()],
            default => [now()->startOfMonth(), now()->endOfMonth()],
        };
    }

    private function generateDates($start, $end)
    {
        $dates = collect();
        $current = $start->copy();

        while ($current <= $end) {
            $dates->push($current->format('Y-m-d'));
            $current->addDay();
        }

        return $dates;
    }

    private function getStockChart($start, $end, $dates)
    {
        $stockInData = StockLog::selectRaw("DATE(created_at) as date, SUM(amount) as total")
            ->where('type', 'in')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('date')
            ->pluck('total', 'date');

        $stockOutData = StockLog::selectRaw("DATE(created_at) as date, SUM(amount) as total")
            ->where('type', 'out')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('date')
            ->pluck('total', 'date');

        $stockIn = [];
        $stockOut = [];

        foreach ($dates as $date) {
            $stockIn[] = $stockInData[$date] ?? 0;
            $stockOut[] = $stockOutData[$date] ?? 0;
        }

        return [$stockIn, $stockOut];
    }

    private function adminData($dates, $stockIn, $stockOut, $activities)
    {
        return [
            'totalItems' => Item::count(),
            'totalStock' => Item::sum('stock'),
            'totalBorrow' => Borrow::count(),
            'totalUsers' => User::count(),

            'recentBorrows' => Borrow::with('user')->latest()->take(5)->get(),

            'borrowStats' => Borrow::select(
                DB::raw('MONTHNAME(created_at) as month'),
                DB::raw('count(*) as total')
            )->groupBy('month')->get(),

            'topItems' => Item::withCount('borrowItems')
                ->orderByDesc('borrow_items_count')
                ->take(5)
                ->get(),

            'lowStockItems' => Item::where('stock', '<=', 5)
                ->orderBy('stock')
                ->get(),

            'dates' => $dates,
            'stockIn' => $stockIn,
            'stockOut' => $stockOut,
            'activities' => $activities,
        ];
    }

    private function staffData($dates, $stockIn, $stockOut, $activities)
    {
        $today = now()->toDateString();

        $taskSummary = [
            'pending' => Borrow::where('status', 'pending')->count(),
            'return_today' => Borrow::whereNotNull('returned_at')
                ->whereDate('returned_at', today())
                ->count(),
            'not_returned' => Borrow::where('status', 'borrowed')->count(),
            'low_stock' => Item::where('stock', '<', 5)->count(),
        ];

        $totalItems = Item::count();
        $totalStock = Item::sum('stock');
        $totalBorrow = Borrow::count();

        $todayTotal = Borrow::whereDate('created_at', $today)->count();
        $todayReturned = Borrow::whereDate('created_at', $today)->where('status', 'returned')->count();
        $todayPending = Borrow::whereDate('created_at', $today)->where('status', 'pending')->count();

        $progress = $todayTotal > 0 ? round(($todayReturned / $todayTotal) * 100) : 0;

        $tasks = Borrow::with('user')->whereDate('created_at', $today)->latest()->take(5)->get();

        $pending = Borrow::where('status', 'pending')->count();
        $returned = Borrow::where('status', 'returned')->count();

        $chartLabels = collect(range(6, 0))->map(fn($i) => now()->subDays($i)->format('d M'));
        $chartData = collect(range(6, 0))->map(fn($i) => Borrow::whereDate('created_at', now()->subDays($i))->count());

        $recentBorrows = Borrow::with('user')->latest()->take(5)->get();

        return [
            'totalItems' => $totalItems,
            'totalStock' => $totalStock,
            'totalBorrow' => $totalBorrow,
            'todayBorrows' => $todayTotal,
            'todayPending' => $todayPending,
            'todayReturned' => $todayReturned,
            'progress' => $progress,
            'tasks' => $tasks,
            'taskSummary' => $taskSummary,
            'pending' => $pending,
            'returned' => $returned,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
            'recentBorrows' => $recentBorrows,
            'dates' => $dates,
            'stockIn' => $stockIn,
            'stockOut' => $stockOut,
            'activities' => $activities,
        ];
    }

    private function siswaData($user)
    {
        $last7Days = collect(range(6, 0))->map(fn($i) => now()->subDays($i)->format('d M'));

        $chartData = collect(range(6, 0))->map(
            fn($i) => Borrow::where('user_id', $user->id)
                ->whereDate('created_at', now()->subDays($i))
                ->count()
        );

        $recentBorrows = Borrow::with('items.item')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return [
            'myBorrows' => Borrow::where('user_id', $user->id)->count(),
            'completedBorrows' => Borrow::where('user_id', $user->id)
                ->where('status', 'returned')
                ->count(),
            'recentBorrows' => $recentBorrows,
            'chartLabels' => $last7Days,
            'chartData' => $chartData,
        ];
    }
}
