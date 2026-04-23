<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\ClassRoom;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ===== 1. Tạo 5 Khoa =====
        $departments = [
            ['name' => 'Công nghệ thông tin', 'code' => 'CNTT', 'description' => 'Khoa Công nghệ thông tin'],
            ['name' => 'Điện tử viễn thông', 'code' => 'DTVT', 'description' => 'Khoa Điện tử viễn thông'],
            ['name' => 'Kinh tế', 'code' => 'KT', 'description' => 'Khoa Kinh tế'],
            ['name' => 'Ngoại ngữ', 'code' => 'NN', 'description' => 'Khoa Ngoại ngữ'],
            ['name' => 'Xây dựng', 'code' => 'XD', 'description' => 'Khoa Xây dựng'],
        ];

        $createdDepartments = [];
        foreach ($departments as $dept) {
            $createdDepartments[$dept['code']] = Department::create($dept);
        }

        // ===== 2. Tạo 10 Lớp (2 lớp mỗi khoa) =====
        $classes = [];
        foreach ($createdDepartments as $code => $dept) {
            for ($i = 1; $i <= 2; $i++) {
                $classes[] = ClassRoom::create([
                    'name' => "Lớp 22{$code}{$i}",
                    'code' => "22{$code}{$i}",
                    'department_id' => $dept->id,
                    'academic_year' => '2022-2026',
                ]);
            }
        }

        // ===== 3. Tạo 15 Môn học (3 môn mỗi khoa) =====
        $subjectsData = [
            'CNTT' => [
                ['name' => 'Lập trình Web', 'code' => 'CNTT01', 'credits' => 3],
                ['name' => 'Cơ sở dữ liệu', 'code' => 'CNTT02', 'credits' => 3],
                ['name' => 'Mạng máy tính', 'code' => 'CNTT03', 'credits' => 3],
            ],
            'DTVT' => [
                ['name' => 'Kỹ thuật điện', 'code' => 'DTVT01', 'credits' => 3],
                ['name' => 'Điện tử số', 'code' => 'DTVT02', 'credits' => 2],
                ['name' => 'Xử lý tín hiệu', 'code' => 'DTVT03', 'credits' => 3],
            ],
            'KT' => [
                ['name' => 'Kinh tế vi mô', 'code' => 'KT01', 'credits' => 3],
                ['name' => 'Kinh tế vĩ mô', 'code' => 'KT02', 'credits' => 3],
                ['name' => 'Marketing', 'code' => 'KT03', 'credits' => 2],
            ],
            'NN' => [
                ['name' => 'Tiếng Anh 1', 'code' => 'NN01', 'credits' => 4],
                ['name' => 'Tiếng Anh 2', 'code' => 'NN02', 'credits' => 4],
                ['name' => 'Tiếng Nhật', 'code' => 'NN03', 'credits' => 3],
            ],
            'XD' => [
                ['name' => 'Cơ học kết cấu', 'code' => 'XD01', 'credits' => 3],
                ['name' => 'Vật liệu xây dựng', 'code' => 'XD02', 'credits' => 2],
                ['name' => 'Thiết kế công trình', 'code' => 'XD03', 'credits' => 4],
            ],
        ];

        $subjects = [];
        foreach ($subjectsData as $deptCode => $subjectList) {
            foreach ($subjectList as $subjectItem) {
                $subjects[] = Subject::create([
                    'name' => $subjectItem['name'],
                    'code' => $subjectItem['code'],
                    'credits' => $subjectItem['credits'],
                    'department_id' => $createdDepartments[$deptCode]->id,
                    'description' => 'Môn ' . $subjectItem['name'],
                ]);
            }
        }

        // ===== 4. Tạo 3 Users =====
        $admin = User::create([
            'name' => 'Quản trị viên',
            'email' => 'admin@edu.vn',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '0901000001',
            'address' => 'Đà Nẵng',
            'status' => 'active',
        ]);

        $teacher = User::create([
            'name' => 'Nguyễn Văn Giảng',
            'email' => 'teacher@edu.vn',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'phone' => '0901000002',
            'address' => 'Đà Nẵng',
            'status' => 'active',
        ]);

        $studentUser = User::create([
            'name' => 'Trần Văn Sinh Viên',
            'email' => 'student@edu.vn',
            'password' => Hash::make('password'),
            'role' => 'student',
            'phone' => '0901000003',
            'address' => 'Đà Nẵng',
            'status' => 'active',
        ]);

        // ===== 5. Tạo 30 Sinh viên ngẫu nhiên =====
        $faker = fake('vi_VN');
        $students = [];

        foreach ($classes as $index => $class) {
            // Mỗi lớp 3 sinh viên = 30 sinh viên
            for ($i = 0; $i < 3; $i++) {
                $studentCode = '22' . str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT);
                $gender = $faker->randomElement(['male', 'female']);

                $students[] = Student::create([
                    'user_id' => null,
                    'student_code' => $studentCode,
                    'full_name' => $faker->name($gender),
                    'email' => $faker->unique()->safeEmail(),
                    'phone' => $faker->phoneNumber(),
                    'gender' => $gender,
                    'date_of_birth' => $faker->dateTimeBetween('2000-01-01', '2004-12-31')->format('Y-m-d'),
                    'address' => $faker->address(),
                    'class_id' => $class->id,
                    'status' => 'active',
                ]);
            }
        }

        // Gán user sinh viên cho sinh viên đầu tiên
        if (count($students) > 0) {
            $students[0]->update(['user_id' => $studentUser->id]);
        }

        // ===== 6. Tạo 50 bản ghi Điểm ngẫu nhiên =====
        $semesters = [1, 2];
        $academicYears = ['2022-2023', '2023-2024', '2024-2025'];

        $gradeKeys = [];
        $gradeCount = 0;
        while ($gradeCount < 50) {
            $studentId = $students[array_rand($students)]->id;
            $subjectId = $subjects[array_rand($subjects)]->id;
            $semester = $faker->randomElement($semesters);
            $academicYear = $faker->randomElement($academicYears);
            $key = "{$studentId}-{$subjectId}-{$semester}-{$academicYear}";

            if (isset($gradeKeys[$key])) {
                continue;
            }
            $gradeKeys[$key] = true;

            $midterm = round($faker->randomFloat(1, 0, 10), 1);
            $final = round($faker->randomFloat(1, 0, 10), 1);

            Grade::create([
                'student_id' => $studentId,
                'subject_id' => $subjectId,
                'midterm_score' => $midterm,
                'final_score' => $final,
                'semester' => $semester,
                'academic_year' => $academicYear,
                'teacher_id' => $teacher->id,
            ]);
            $gradeCount++;
        }

        // ===== 7. Tạo 20 Lịch học =====
        $daysOfWeek = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        $rooms = ['A101', 'A102', 'A201', 'A202', 'B101', 'B102', 'B201', 'B202', 'C101', 'C102'];
        $timeSlots = [
            ['07:00', '09:30'],
            ['09:45', '12:00'],
            ['13:00', '15:30'],
            ['15:45', '17:30'],
        ];

        for ($i = 0; $i < 20; $i++) {
            $timeSlot = $faker->randomElement($timeSlots);

            Schedule::create([
                'class_id' => $classes[array_rand($classes)]->id,
                'subject_id' => $subjects[array_rand($subjects)]->id,
                'teacher_id' => $teacher->id,
                'day_of_week' => $faker->randomElement($daysOfWeek),
                'start_time' => $timeSlot[0],
                'end_time' => $timeSlot[1],
                'room' => $faker->randomElement($rooms),
                'semester' => $faker->randomElement($semesters),
                'academic_year' => $faker->randomElement($academicYears),
            ]);
        }
    }
}
