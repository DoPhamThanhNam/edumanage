<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Department;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Subject;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalClasses = ClassRoom::count();
        $totalDepartments = Department::count();
        $totalSubjects = Subject::count();
        $recentStudents = Student::with('classRoom')->latest()->take(5)->get();

        $dayMap = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
        $today = strtolower(date('l'));
        $todaySchedules = Schedule::with(['classRoom', 'subject', 'teacher'])
            ->where('day_of_week', $today)
            ->orderBy('start_time')
            ->get();

        return view('dashboard', compact(
            'totalStudents', 'totalClasses', 'totalDepartments', 'totalSubjects',
            'recentStudents', 'todaySchedules'
        ));
    }
}
