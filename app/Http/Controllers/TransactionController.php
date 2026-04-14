<?php

namespace App\Http\Controllers;

use App\Models\Worker;
use App\Models\Service;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Branch;
use App\Services\CommissionCalculatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function create()
    {
        $user = auth()->user();

        $workers = Worker::when(!$user->isSuperAdmin(), fn($q) => $q->where('branch_id', $user->branch_id))->get();

        $services = Service::where(function($q) use ($user) {
            if (!$user->isSuperAdmin()) {
                $q->where('branch_id', $user->branch_id)->orWhereNull('branch_id');
            }
        })->get();

        $products = Product::where(function($q) use ($user) {
            if (!$user->isSuperAdmin()) {
                $q->where('branch_id', $user->branch_id)->orWhereNull('branch_id');
            }
        })->get();

        return view('transactions.create', compact('workers', 'services', 'products'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $validated = $request->validate([
            'date'          => 'required|date',
            'worker_id'     => 'required|exists:workers,id',
            'customer_name' => 'nullable|string',
            'customer_phone'=> 'nullable|string',
            'services'      => 'nullable|array',
            'products'      => 'nullable|array',
        ]);

        $serviceIds = $validated['services'] ?? [];
        $productIds = $validated['products'] ?? [];

        $calc = app(CommissionCalculatorService::class)
            ->calculate($validated['worker_id'], $serviceIds, $productIds);

        $worker = Worker::findOrFail($validated['worker_id']);

        DB::transaction(function() use ($validated, $worker, $serviceIds, $productIds, $calc, $user) {
            $branchId = $worker->branch_id ?? ($user->isSuperAdmin() ? 1 : $user->branch_id);

            $transaction = Transaction::create([
                'branch_id'        => $branchId,
                'worker_id'        => $worker->id,
                'date'             => $validated['date'],
                'customer_name'    => $validated['customer_name'] ?? null,
                'customer_phone'   => $validated['customer_phone'] ?? null,
                'service_total'    => $calc['service_total'],
                'product_total'    => $calc['product_total'],
                'commission_total' => $calc['commission_total'],
                'total_bill'       => $calc['total_bill'],
            ]);

            foreach ($serviceIds as $sId) {
                $service = Service::find($sId);
                if ($service) $transaction->services()->attach($sId, ['price' => $service->price]);
            }

            foreach ($productIds as $pId) {
                $product = Product::find($pId);
                if ($product) {
                    $transaction->products()->attach($pId, ['price' => $product->price]);
                    $product->decrement('stock', 1);
                    \App\Models\ProductMovement::create([
                        'product_id' => $product->id,
                        'branch_id'  => $branchId,
                        'type'       => 'sale',
                        'quantity'   => 1,
                        'note'       => 'Bán qua Hóa Đơn – ' . ($transaction->customer_name ?? 'Khách Lẻ')
                    ]);
                }
            }
        });

        return redirect()->route('dashboard')->with('success', 'Lưu hóa đơn thành công!');
    }
}
