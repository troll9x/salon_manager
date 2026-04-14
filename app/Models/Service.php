<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price', 'type', 'fixed_commission', 'branch_id'];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function transactions()
    {
        return $this->belongsToMany(Transaction::class, 'transaction_services')
            ->withPivot('price')
            ->withTimestamps();
    }
}
