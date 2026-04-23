<?php

namespace App\Exports;

use App\Models\Subject;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SubjectsExport implements FromCollection, WithHeadings, WithMapping
{
    private $row = 0;

    public function __construct()
    {
        $this->row = 0;
    }

    public function collection()
    {
        return Subject::with('department')->get();
    }

    public function headings(): array
    {
        return [
            'STT',
            'Mã môn',
            'Tên môn',
            'Số tín chỉ',
            'Khoa',
            'Mô tả',
        ];
    }

    public function map($subject): array
    {
        $this->row++;

        return [
            $this->row,
            $subject->code,
            $subject->name,
            $subject->credits,
            $subject->department->name ?? '',
            $subject->description,
        ];
    }
}
