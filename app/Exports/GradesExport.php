<?php

namespace App\Exports;

use App\Models\Grade;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class GradesExport implements FromCollection, WithHeadings, WithMapping
{
    private $row = 0;
    private $filters = [];

    public function __construct(array $filters = [])
    {
        $this->row = 0;
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Grade::with(['student', 'subject']);

        if (!empty($this->filters['class_id'])) {
            $query->whereHas('student', function ($q) {
                $q->where('class_id', $this->filters['class_id']);
            });
        }

        if (!empty($this->filters['subject_id'])) {
            $query->where('subject_id', $this->filters['subject_id']);
        }

        if (!empty($this->filters['semester'])) {
            $query->where('semester', $this->filters['semester']);
        }

        if (!empty($this->filters['academic_year'])) {
            $query->where('academic_year', $this->filters['academic_year']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'STT',
            'MSSV',
            'Họ tên SV',
            'Môn học',
            'Điểm GK',
            'Điểm CK',
            'Điểm TB',
            'Học kỳ',
            'Năm học',
        ];
    }

    public function map($grade): array
    {
        $this->row++;

        return [
            $this->row,
            $grade->student->student_code ?? '',
            $grade->student->full_name ?? '',
            $grade->subject->name ?? '',
            $grade->midterm_score,
            $grade->final_score,
            $grade->average_score,
            $grade->semester,
            $grade->academic_year,
        ];
    }
}
