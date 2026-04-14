<?php

namespace App\Http\Controllers;

use App\Models\Worker;
use App\Models\Branch;
use Illuminate\Http\Request;

class WorkerController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Worker::query();
        if (!$user->isSuperAdmin()) {
            $query->where('branch_id', $user->branch_id);
        }
        $workers = $query->with('branch')->get();
        $branches = Branch::all();
        return view('workers.index', compact('workers', 'branches'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'comm_cut_normal' => 'required|numeric',
            'comm_cut_kid' => 'required|numeric',
            'comm_cut_teen' => 'required|numeric',
            'comm_product' => 'required|numeric',
            'comm_machine' => 'required|numeric',
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        $validated['is_product_percent'] = $request->has('is_product_percent');
        $validated['is_machine_percent'] = $request->has('is_machine_percent');

        if (!$user->isSuperAdmin()) {
            $validated['branch_id'] = $user->branch_id;
        }

        Worker::create($validated);
        return back()->with('success', 'Thêm nhân viên thành công!');
    }

    public function edit(Worker $worker)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $worker->branch_id !== $user->branch_id) {
            abort(403);
        }
        $branches = Branch::all();
        return view('workers.edit', compact('worker', 'branches'));
    }

    public function update(Request $request, Worker $worker)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $worker->branch_id !== $user->branch_id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'comm_cut_normal' => 'required|numeric',
            'comm_cut_kid' => 'required|numeric',
            'comm_cut_teen' => 'required|numeric',
            'comm_product' => 'required|numeric',
            'comm_machine' => 'required|numeric',
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        $validated['is_product_percent'] = $request->has('is_product_percent');
        $validated['is_machine_percent'] = $request->has('is_machine_percent');

        if (!$user->isSuperAdmin()) {
            $validated['branch_id'] = $user->branch_id;
        }

        $worker->update($validated);
        return redirect()->route('workers.index')->with('success', 'Cập nhật thành công!');
    }

    public function destroy(Worker $worker)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $worker->branch_id !== $user->branch_id) {
            abort(403);
        }
        $worker->delete();
        return back()->with('success', 'Xóa nhân viên thành công!');
    }
}
