<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Branch;
use App\Models\Worker;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $today = Carbon::today();

        $todayRevenue = Transaction::whereDate('date', $today)
            ->when(!$user->isSuperAdmin(), fn($q) => $q->where('branch_id', $user->branch_id))
            ->sum('total_bill');

        $todayCommission = Transaction::whereDate('date', $today)
            ->when(!$user->isSuperAdmin(), fn($q) => $q->where('branch_id', $user->branch_id))
            ->sum('commission_total');

        $todayTransactions = Transaction::whereDate('date', $today)
            ->when(!$user->isSuperAdmin(), fn($q) => $q->where('branch_id', $user->branch_id))
            ->count();

        // Top workers this month
        $monthStart = Carbon::now()->startOfMonth();
        $topWorkers = Worker::when(!$user->isSuperAdmin(), fn($q) => $q->where('branch_id', $user->branch_id))
            ->withSum(['transactions as month_commission' => function($q) use ($monthStart) {
                $q->where('date', '>=', $monthStart);
            }], 'commission_total')
            ->orderByDesc('month_commission')
            ->limit(5)
            ->get();

        $branches = $user->isSuperAdmin() ? Branch::all() : null;

        return view('dashboard', compact('todayRevenue', 'todayCommission', 'todayTransactions', 'topWorkers', 'branches'));
    }
}
