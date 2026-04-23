<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\ClassRoom;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::with('classRoom.department')
            ->when($request->search, function ($query, $search) {
                $query->where('full_name', 'like', "%{$search}%")
                    ->orWhere('student_code', 'like', "%{$search}%");
            })
            ->when($request->class_id, function ($query, $classId) {
                $query->where('class_id', $classId);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderBy($request->get('sort_by', 'id'), $request->get('sort_order', 'asc'))
            ->paginate(15)
            ->withQueryString();

        $classes = ClassRoom::all();

        return view('students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $classes = ClassRoom::with('department')->get();

        return view('students.create', compact('classes'));
    }

    public function store(StoreStudentRequest $request)
    {
        $user = User::create([
            'name' => $request->full_name,
            'email' => $request->email,
            'password' => Hash::make('password'),
            'role' => 'student',
            'phone' => $request->phone,
            'address' => $request->address,
            'status' => $request->status,
        ]);

        $data = $request->validated();
        $data['user_id'] = $user->id;
        Student::create($data);

        return redirect()->route('students.index')
            ->with('success', 'Thêm thành công! Tài khoản đăng nhập: ' . $request->email . ' / password');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $classes = ClassRoom::with('department')->get();

        return view('students.edit', compact('student', 'classes'));
    }

    public function update(UpdateStudentRequest $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->validated());

        if ($student->user_id && $student->user) {
            $student->user->update([
                'name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'status' => $request->status,
            ]);
        }

        return redirect()->route('students.index')
            ->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        if ($student->user_id) {
            User::find($student->user_id)?->delete();
        }

        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Xóa thành công!');
    }

    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\StudentsExport, 'danh-sach-sinh-vien.xlsx');
    }
}
