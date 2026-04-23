<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGradeRequest;
use App\Http\Requests\UpdateGradeRequest;
use App\Models\ClassRoom;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $grades = Grade::with(['student.classRoom', 'subject', 'teacher'])
            ->when($request->search, function ($query, $search) {
                $query->whereHas('student', function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('student_code', 'like', "%{$search}%");
                })->orWhereHas('subject', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->when($request->class_id, function ($query, $classId) {
                $query->whereHas('student', function ($q) use ($classId) {
                    $q->where('class_id', $classId);
                });
            })
            ->when($request->subject_id, function ($query, $subjectId) {
                $query->where('subject_id', $subjectId);
            })
            ->when($request->semester, function ($query, $semester) {
                $query->where('semester', $semester);
            })
            ->when($request->academic_year, function ($query, $academicYear) {
                $query->where('academic_year', $academicYear);
            })
            ->orderBy($request->get('sort_by', 'id'), $request->get('sort_order', 'asc'))
            ->paginate(15)
            ->withQueryString();

        $classes = ClassRoom::all();
        $subjects = Subject::all();

        return view('grades.index', compact('grades', 'classes', 'subjects'));
    }

    public function create()
    {
        $students = Student::with('classRoom')->get();
        $subjects = Subject::all();

        return view('grades.create', compact('students', 'subjects'));
    }

    public function store(StoreGradeRequest $request)
    {
        Grade::create($request->validated());

        return redirect()->route('grades.index')
            ->with('success', 'Thêm thành công!');
    }

    public function edit($id)
    {
        $grade = Grade::with(['student', 'subject'])->findOrFail($id);
        $students = Student::with('classRoom')->get();
        $subjects = Subject::all();

        return view('grades.edit', compact('grade', 'students', 'subjects'));
    }

    public function update(UpdateGradeRequest $request, $id)
    {
        $grade = Grade::findOrFail($id);
        $grade->update($request->validated());

        return redirect()->route('grades.index')
            ->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        $grade = Grade::findOrFail($id);
        $grade->delete();

        return redirect()->route('grades.index')
            ->with('success', 'Xóa thành công!');
    }

    public function export(Request $request)
    {
        $filters = $request->only(['class_id', 'subject_id', 'semester', 'academic_year']);
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\GradesExport($filters), 'bang-diem.xlsx');
    }

    public function studentTranscript($studentId)
    {
        $student = Student::with('classRoom.department')->findOrFail($studentId);

        $grades = Grade::with('subject')
            ->where('student_id', $studentId)
            ->orderBy('academic_year')
            ->orderBy('semester')
            ->get();

        return view('grades.transcript', compact('student', 'grades'));
    }
}
