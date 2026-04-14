<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductMovement;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Product::query();
        if (!$user->isSuperAdmin()) {
            $query->where('branch_id', $user->branch_id);
        }
        $products = $query->with('branch')->get();
        $branches = Branch::all();
        
        return view('products.index', compact('products', 'branches'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'commission' => 'required|numeric',
            'category' => 'required|in:product,machine',
            'branch_id' => 'nullable|exists:branches,id'
        ]);

        if (!$user->isSuperAdmin()) {
            $validated['branch_id'] = $user->branch_id;
        }

        Product::create($validated);
        return back()->with('success', 'Thêm sản phẩm thành công!');
    }

    public function edit(Product $product)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $product->branch_id !== $user->branch_id) {
            abort(403);
        }
        $branches = Branch::all();
        return view('products.edit', compact('product', 'branches'));
    }

    public function update(Request $request, Product $product)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $product->branch_id !== $user->branch_id) {
            abort(403);
        }

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'price'     => 'required|numeric|min:0',
            'category'  => 'required|in:product,machine',
            'stock'     => 'required|integer|min:0',
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        if (!$user->isSuperAdmin()) {
            $validated['branch_id'] = $product->branch_id;
        }

        // Keep commission value unchanged
        $validated['commission'] = $product->commission;

        $product->update($validated);
        return redirect()->route('products.index')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function destroy(Product $product)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $product->branch_id !== $user->branch_id) {
            abort(403);
        }
        $product->delete();
        return back()->with('success', 'Xóa sản phẩm thành công!');
    }

    public function movementsIndex(Request $request)
    {
        $user = auth()->user();
        $query = ProductMovement::with('product');
        if (!$user->isSuperAdmin()) {
            $query->where('branch_id', $user->branch_id);
        }
        $movements = $query->latest()->get();
        
        $products = Product::where(function($q) use ($user) {
            if (!$user->isSuperAdmin()) {
                $q->where('branch_id', $user->branch_id);
            }
        })->get();

        return view('products.movements', compact('movements', 'products'));
    }

    public function storeMovement(Request $request)
    {
        $user = auth()->user();
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:import,export',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string'
        ]);

        $product = Product::findOrFail($validated['product_id']);
        
        DB::transaction(function() use ($validated, $product, $user) {
            ProductMovement::create([
                'product_id' => $product->id,
                'branch_id' => $product->branch_id ?? ($user->isSuperAdmin() ? 1 : $user->branch_id),
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'note' => $validated['note']
            ]);

            if ($validated['type'] === 'import') {
                $product->increment('stock', $validated['quantity']);
            } else {
                $product->decrement('stock', $validated['quantity']);
            }
        });

        return back()->with('success', 'Tạo phiếu ' . ($validated['type'] == 'import' ? 'nhập' : 'xuất') . ' kho thành công!');
    }
}
