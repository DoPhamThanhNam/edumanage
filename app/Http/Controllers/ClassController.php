<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClassRequest;
use App\Http\Requests\UpdateClassRequest;
use App\Models\ClassRoom;
use App\Models\Department;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        $classes = ClassRoom::with('department')
            ->withCount('students')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->when($request->department_id, function ($query, $departmentId) {
                $query->where('department_id', $departmentId);
            })
            ->orderBy($request->get('sort_by', 'id'), $request->get('sort_order', 'asc'))
            ->paginate(10)
            ->withQueryString();

        $departments = Department::all();

        return view('classes.index', compact('classes', 'departments'));
    }

    public function create()
    {
        $departments = Department::all();

        return view('classes.create', compact('departments'));
    }

    public function store(StoreClassRequest $request)
    {
        ClassRoom::create($request->validated());

        return redirect()->route('classes.index')
            ->with('success', 'Thêm thành công!');
    }

    public function edit($id)
    {
        $class = ClassRoom::findOrFail($id);
        $departments = Department::all();

        return view('classes.edit', compact('class', 'departments'));
    }

    public function update(UpdateClassRequest $request, $id)
    {
        $class = ClassRoom::findOrFail($id);
        $class->update($request->validated());

        return redirect()->route('classes.index')
            ->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        $class = ClassRoom::withCount('students')->findOrFail($id);

        if ($class->students_count > 0) {
            return redirect()->route('classes.index')
                ->with('error', 'Không thể xóa lớp này vì còn sinh viên thuộc lớp.');
        }

        $class->delete();

        return redirect()->route('classes.index')
            ->with('success', 'Xóa thành công!');
    }

    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\ClassesExport, 'danh-sach-lop.xlsx');
    }
}
