<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workers', function (Blueprint $table) {
            $table->dropColumn('base_cut');
            $table->decimal('comm_cut_normal', 15, 2)->default(0);
            $table->decimal('comm_cut_kid', 15, 2)->default(0);
            $table->decimal('comm_cut_teen', 15, 2)->default(0);
            $table->decimal('comm_product', 15, 2)->default(0);
            $table->decimal('comm_machine', 15, 2)->default(0);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->enum('category', ['product', 'machine'])->default('product');
        });
    }

    public function down(): void
    {
        Schema::table('workers', function (Blueprint $table) {
            $table->decimal('base_cut', 15, 2)->default(0);
            $table->dropColumn(['comm_cut_normal', 'comm_cut_kid', 'comm_cut_teen', 'comm_product', 'comm_machine']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};
