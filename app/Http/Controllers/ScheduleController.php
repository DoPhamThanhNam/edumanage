<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreScheduleRequest;
use App\Http\Requests\UpdateScheduleRequest;
use App\Models\ClassRoom;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $schedules = Schedule::with(['classRoom', 'subject', 'teacher'])
            ->when($request->class_id, function ($query, $classId) {
                $query->where('class_id', $classId);
            })
            ->when($request->day_of_week, function ($query, $day) {
                $query->where('day_of_week', $day);
            })
            ->when($request->search, function ($query, $search) {
                $query->whereHas('classRoom', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhereHas('subject', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->orderBy($request->get('sort_by', 'id'), $request->get('sort_order', 'asc'))
            ->paginate(10)
            ->withQueryString();

        $classes = ClassRoom::all();

        return view('schedules.index', compact('schedules', 'classes'));
    }

    public function create()
    {
        $classes = ClassRoom::all();
        $subjects = Subject::all();
        $teachers = User::where('role', User::ROLE_TEACHER)->get();

        return view('schedules.create', compact('classes', 'subjects', 'teachers'));
    }

    public function store(StoreScheduleRequest $request)
    {
        Schedule::create($request->validated());

        return redirect()->route('schedules.index')
            ->with('success', 'Thêm thành công!');
    }

    public function edit($id)
    {
        $schedule = Schedule::with(['classRoom', 'subject', 'teacher'])->findOrFail($id);
        $classes = ClassRoom::all();
        $subjects = Subject::all();
        $teachers = User::where('role', User::ROLE_TEACHER)->get();

        return view('schedules.edit', compact('schedule', 'classes', 'subjects', 'teachers'));
    }

    public function update(UpdateScheduleRequest $request, $id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->update($request->validated());

        return redirect()->route('schedules.index')
            ->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('schedules.index')
            ->with('success', 'Xóa thành công!');
    }

    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\SchedulesExport, 'lich-hoc.xlsx');
    }
}
