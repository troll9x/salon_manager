<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Worker extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'branch_id', 
        'comm_cut_normal', 'comm_cut_kid', 'comm_cut_teen', 'comm_product', 'comm_machine',
        'is_product_percent', 'is_machine_percent'
    ];

    protected $casts = [
        'is_product_percent' => 'boolean',
        'is_machine_percent' => 'boolean',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
