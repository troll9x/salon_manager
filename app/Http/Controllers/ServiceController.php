<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Branch;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Service::query();
        if (!$user->isSuperAdmin()) {
            $query->where(function($q) use ($user) {
                $q->where('branch_id', $user->branch_id)->orWhereNull('branch_id');
            });
        }
        $services = $query->with('branch')->get();
        $branches = Branch::all();

        // Nhóm theo loại để hiển thị
        $serviceTypes = [
            'CatThuong'       => 'Cắt Thường',
            'CatTreEm'        => 'Cắt Trẻ Em',
            'CatViThanhNien'  => 'Cắt Vị Thành Niên',
            'HoaChat'         => 'Hóa Chất',
            'Khac'            => 'Khác',
        ];

        return view('services.index', compact('services', 'branches', 'serviceTypes'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'type' => 'required|in:CatThuong,CatTreEm,CatViThanhNien,HoaChat,Khac',
            'fixed_commission' => 'nullable|numeric|min:0',
            'branch_id' => 'nullable|exists:branches,id'
        ]);

        if (!$user->isSuperAdmin()) {
            $validated['branch_id'] = $user->branch_id;
        }

        Service::create($validated);
        return back()->with('success', 'Thêm dịch vụ thành công!');
    }

    public function edit(Service $service)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $service->branch_id !== $user->branch_id) {
            abort(403);
        }

        $branches = Branch::all();
        $serviceTypes = [
            'CatThuong'       => 'Cắt Thường',
            'CatTreEm'        => 'Cắt Trẻ Em',
            'CatViThanhNien'  => 'Cắt Vị Thành Niên',
            'HoaChat'         => 'Hóa Chất',
            'Khac'            => 'Khác',
        ];

        return view('services.edit', compact('service', 'branches', 'serviceTypes'));
    }

    public function update(Request $request, Service $service)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $service->branch_id !== $user->branch_id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'type' => 'required|in:CatThuong,CatTreEm,CatViThanhNien,HoaChat,Khac',
            'fixed_commission' => 'nullable|numeric|min:0',
            'branch_id' => 'nullable|exists:branches,id'
        ]);

        if (!$user->isSuperAdmin()) {
            $validated['branch_id'] = $user->branch_id;
        }

        $service->update($validated);
        return redirect()->route('services.index')->with('success', 'Cập nhật dịch vụ thành công!');
    }

    public function destroy(Service $service)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $service->branch_id !== $user->branch_id) {
            abort(403);
        }
        $service->delete();
        return back()->with('success', 'Xóa dịch vụ thành công!');
    }
}
