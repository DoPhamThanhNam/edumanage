<?php

namespace App\Exports;

use App\Models\Student;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentsExport implements FromCollection, WithHeadings, WithMapping
{
    private $row = 0;

    public function __construct()
    {
        $this->row = 0;
    }

    public function collection()
    {
        return Student::with('classRoom')->get();
    }

    public function headings(): array
    {
        return [
            'STT',
            'MSSV',
            'Họ tên',
            'Email',
            'SĐT',
            'Giới tính',
            'Ngày sinh',
            'Địa chỉ',
            'Lớp',
            'Trạng thái',
        ];
    }

    public function map($student): array
    {
        $this->row++;

        $genderMap = [
            'male' => 'Nam',
            'female' => 'Nữ',
        ];

        $statusMap = [
            'active' => 'Đang học',
            'inactive' => 'Nghỉ học',
            'graduated' => 'Đã tốt nghiệp',
        ];

        return [
            $this->row,
            $student->student_code,
            $student->full_name,
            $student->email,
            $student->phone,
            $genderMap[$student->gender] ?? $student->gender,
            $student->date_of_birth ? Carbon::parse($student->date_of_birth)->format('d/m/Y') : '',
            $student->address,
            $student->classRoom->name ?? '',
            $statusMap[$student->status] ?? $student->status,
        ];
    }
}
