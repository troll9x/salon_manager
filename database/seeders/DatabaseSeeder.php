<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Branch;
use App\Models\Worker;
use App\Models\Service;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Branches
        $branch1 = Branch::create(['name' => 'Chi Nhánh 1', 'address' => 'Hà Nội']);
        $branch2 = Branch::create(['name' => 'Chi Nhánh 2', 'address' => 'Hải Phòng']);

        // Users
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin'
        ]);

        User::create([
            'name' => 'Admin Chi Nhánh 1',
            'email' => 'branch1@admin.com',
            'password' => Hash::make('password'),
            'role' => 'branch_admin',
            'branch_id' => $branch1->id
        ]);

        // Workers
        Worker::create([
            'name' => 'Hiếu',
            'comm_cut_normal' => 30000,
            'comm_cut_kid' => 20000,
            'comm_cut_teen' => 25000,
            'comm_product' => 10,
            'comm_machine' => 10,
            'is_product_percent' => true,
            'is_machine_percent' => true,
            'branch_id' => $branch1->id
        ]);

        // Services
        Service::create([
            'name' => 'Cắt trẻ em',
            'price' => 20000,
            'type' => 'CatTreEm',
            'branch_id' => $branch1->id
        ]);

        Service::create([
            'name' => 'Uốn',
            'price' => 200000,
            'type' => 'HoaChat',
            'branch_id' => $branch1->id
        ]);

        // Products
        Product::create([
            'name' => 'Gôm sáp',
            'price' => 40000,
            'commission' => 10000,
            'stock' => 50,
            'category' => 'normal',
            'branch_id' => $branch1->id
        ]);

        Product::create([
            'name' => 'Dầu gội',
            'price' => 50000,
            'commission' => 15000,
            'stock' => 50,
            'category' => 'normal',
            'branch_id' => $branch1->id
        ]);
    }
}
