<?php

namespace App\Http\Controllers;

use App\Models\Worker;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $month = $request->get('month', Carbon::now()->format('Y-m'));
        $start = Carbon::parse($month . '-01')->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $query = Worker::query();
        if (!$user->isSuperAdmin()) {
            $query->where('branch_id', $user->branch_id);
        }

        $workers = $query->with(['transactions' => function($q) use ($start, $end) {
            $q->whereBetween('date', [$start, $end]);
        }, 'branch'])->get()->map(function($worker) {
            $worker->month_service_total = $worker->transactions->sum('service_total');
            $worker->month_product_total = $worker->transactions->sum('product_total');
            $worker->month_commission    = $worker->transactions->sum('commission_total');
            $worker->transaction_count   = $worker->transactions->count();
            return $worker;
        });

        return view('reports.index', compact('workers', 'month'));
    }
}
