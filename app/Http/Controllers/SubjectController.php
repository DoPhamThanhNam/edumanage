<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubjectRequest;
use App\Http\Requests\UpdateSubjectRequest;
use App\Models\Department;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $subjects = Subject::with('department')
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

        return view('subjects.index', compact('subjects', 'departments'));
    }

    public function create()
    {
        $departments = Department::all();

        return view('subjects.create', compact('departments'));
    }

    public function store(StoreSubjectRequest $request)
    {
        Subject::create($request->validated());

        return redirect()->route('subjects.index')
            ->with('success', 'Thêm thành công!');
    }

    public function edit($id)
    {
        $subject = Subject::findOrFail($id);
        $departments = Department::all();

        return view('subjects.edit', compact('subject', 'departments'));
    }

    public function update(UpdateSubjectRequest $request, $id)
    {
        $subject = Subject::findOrFail($id);
        $subject->update($request->validated());

        return redirect()->route('subjects.index')
            ->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        $subject = Subject::withCount(['grades', 'schedules'])->findOrFail($id);

        if ($subject->grades_count > 0 || $subject->schedules_count > 0) {
            return redirect()->route('subjects.index')
                ->with('error', 'Không thể xóa môn học này vì còn dữ liệu điểm hoặc lịch học liên quan.');
        }

        $subject->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'Xóa thành công!');
    }

    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\SubjectsExport, 'danh-sach-mon-hoc.xlsx');
    }
}
