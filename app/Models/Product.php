<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price', 'commission', 'branch_id', 'stock', 'category'];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function transactions()
    {
        return $this->belongsToMany(Transaction::class, 'transaction_products')
            ->withPivot('price')
            ->withTimestamps();
    }

    public function movements()
    {
        return $this->hasMany(ProductMovement::class);
    }
}
