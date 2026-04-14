<?php

namespace App\Services;

use App\Models\Worker;
use App\Models\Service;
use App\Models\Product;

class CommissionCalculatorService
{
    public function calculate($workerId, array $serviceIds, array $productIds)
    {
        $worker = Worker::findOrFail($workerId);
        $services = Service::whereIn('id', $serviceIds)->get();
        // Since product ID might be duplicated if same product selected multiple times 
        // (though multi-select prevents it, we just iterate IDs if we change logic).
        // For now get() is fine.
        $products = Product::whereIn('id', $productIds)->get();

        $serviceTotal = $services->sum('price');
        $productTotal = $products->sum('price');
        
        $serviceCommission = 0;

        foreach ($services as $service) {
            if ($service->fixed_commission > 0) {
                $serviceCommission += $service->fixed_commission;
            } else {
                switch ($service->type) {
                    case 'HoaChat':
                        $serviceCommission += ($service->price * 0.3);
                        break;
                    case 'CatThuong':
                        $serviceCommission += $worker->comm_cut_normal;
                        break;
                    case 'CatTreEm':
                        $serviceCommission += $worker->comm_cut_kid;
                        break;
                    case 'CatViThanhNien':
                        $serviceCommission += $worker->comm_cut_teen;
                        break;
                }
            }
        }

        $productCommission = 0;
        foreach ($products as $product) {
            if ($product->category === 'machine') {
                $productCommission += $worker->is_machine_percent 
                    ? ($product->price * ($worker->comm_machine / 100))
                    : $worker->comm_machine;
            } else {
                $productCommission += $worker->is_product_percent 
                    ? ($product->price * ($worker->comm_product / 100))
                    : $worker->comm_product;
            }
        }

        $commissionTotal = $serviceCommission + $productCommission;
        $totalBill = $serviceTotal + $productTotal;

        return [
            'service_total' => $serviceTotal,
            'product_total' => $productTotal,
            'commission_total' => $commissionTotal,
            'total_bill' => $totalBill
        ];
    }
}
