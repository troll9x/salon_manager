<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::withCount(['workers', 'users'])->get();
        return view('branches.index', compact('branches'));
    }

    public function create()
    {
        return view('branches.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'address'          => 'nullable|string|max:500',
            'admin_name'       => 'nullable|string|max:255',
            'admin_email'      => 'nullable|email|unique:users,email',
            'admin_password'   => 'nullable|string|min:6',
        ]);

        $branch = Branch::create([
            'name'    => $validated['name'],
            'address' => $validated['address'] ?? null,
        ]);

        // Tạo tài khoản admin chi nhánh nếu có nhập
        if (!empty($validated['admin_email']) && !empty($validated['admin_password'])) {
            User::create([
                'name'      => $validated['admin_name'] ?? 'Admin ' . $branch->name,
                'email'     => $validated['admin_email'],
                'password'  => Hash::make($validated['admin_password']),
                'role'      => 'branch_admin',
                'branch_id' => $branch->id,
            ]);
        }

        return redirect()->route('branches.index')
            ->with('success', 'Tạo chi nhánh "' . $branch->name . '" thành công!');
    }

    public function show(Branch $branch)
    {
        $branch->load(['workers', 'users']);
        return view('branches.show', compact('branch'));
    }

    public function edit(Branch $branch)
    {
        $admins = User::where('branch_id', $branch->id)
            ->where('role', 'branch_admin')
            ->get();
        return view('branches.edit', compact('branch', 'admins'));
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
        ]);

        $branch->update($validated);

        return redirect()->route('branches.index')
            ->with('success', 'Cập nhật chi nhánh thành công!');
    }

    public function destroy(Branch $branch)
    {
        // Không cho xóa nếu còn nhân viên
        if ($branch->workers()->count() > 0) {
            return back()->with('error', 'Không thể xóa chi nhánh đang có nhân viên!');
        }

        $branch->delete();
        return redirect()->route('branches.index')
            ->with('success', 'Đã xóa chi nhánh thành công!');
    }
}
