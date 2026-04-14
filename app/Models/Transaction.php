<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'date', 'customer_name', 'customer_phone', 'worker_id', 
        'branch_id', 'service_total', 'product_total', 
        'commission_total', 'total_bill'
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'transaction_services')
            ->withPivot('price')
            ->withTimestamps();
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'transaction_products')
            ->withPivot('price')
            ->withTimestamps();
    }
}
