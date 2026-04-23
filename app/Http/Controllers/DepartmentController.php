<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $departments = Department::withCount(['classes', 'subjects'])
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->orderBy($request->get('sort_by', 'id'), $request->get('sort_order', 'asc'))
            ->paginate(10)
            ->withQueryString();

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(StoreDepartmentRequest $request)
    {
        Department::create($request->validated());

        return redirect()->route('departments.index')
            ->with('success', 'Thêm thành công!');
    }

    public function edit($id)
    {
        $department = Department::findOrFail($id);

        return view('departments.edit', compact('department'));
    }

    public function update(UpdateDepartmentRequest $request, $id)
    {
        $department = Department::findOrFail($id);
        $department->update($request->validated());

        return redirect()->route('departments.index')
            ->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        $department = Department::withCount(['classes', 'subjects'])->findOrFail($id);

        if ($department->classes_count > 0 || $department->subjects_count > 0) {
            return redirect()->route('departments.index')
                ->with('error', 'Không thể xóa khoa này vì còn lớp hoặc môn học thuộc khoa.');
        }

        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Xóa thành công!');
    }

    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\DepartmentsExport, 'danh-sach-khoa.xlsx');
    }
}
