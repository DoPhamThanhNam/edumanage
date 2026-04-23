<?php

namespace App\Exports;

use App\Models\Department;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DepartmentsExport implements FromCollection, WithHeadings, WithMapping
{
    private $row = 0;

    public function __construct()
    {
        $this->row = 0;
    }

    public function collection()
    {
        return Department::withCount(['classes', 'subjects'])->get();
    }

    public function headings(): array
    {
        return [
            'STT',
            'Mã khoa',
            'Tên khoa',
            'Mô tả',
            'Số lớp',
            'Số môn học',
        ];
    }

    public function map($dept): array
    {
        $this->row++;

        return [
            $this->row,
            $dept->code,
            $dept->name,
            $dept->description,
            $dept->classes_count,
            $dept->subjects_count,
        ];
    }
}
