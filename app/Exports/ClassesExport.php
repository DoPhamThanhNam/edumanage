<?php

namespace App\Exports;

use App\Models\ClassRoom;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ClassesExport implements FromCollection, WithHeadings, WithMapping
{
    private $row = 0;

    public function __construct()
    {
        $this->row = 0;
    }

    public function collection()
    {
        return ClassRoom::with('department')->withCount('students')->get();
    }

    public function headings(): array
    {
        return [
            'STT',
            'Mã lớp',
            'Tên lớp',
            'Khoa',
            'Niên khóa',
            'Số sinh viên',
        ];
    }

    public function map($class): array
    {
        $this->row++;

        return [
            $this->row,
            $class->code,
            $class->name,
            $class->department->name ?? '',
            $class->academic_year,
            $class->students_count,
        ];
    }
}
