<?php

namespace App\Exports;

use App\Models\Schedule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SchedulesExport implements FromCollection, WithHeadings, WithMapping
{
    private $row = 0;

    public function __construct()
    {
        $this->row = 0;
    }

    public function collection()
    {
        return Schedule::with(['classRoom', 'subject', 'teacher'])->get();
    }

    public function headings(): array
    {
        return [
            'STT',
            'Lớp',
            'Môn học',
            'Giảng viên',
            'Thứ',
            'Giờ bắt đầu',
            'Giờ kết thúc',
            'Phòng',
            'Học kỳ',
            'Năm học',
        ];
    }

    public function map($schedule): array
    {
        $this->row++;

        $dayMap = [
            'monday'    => 'Thứ 2',
            'tuesday'   => 'Thứ 3',
            'wednesday' => 'Thứ 4',
            'thursday'  => 'Thứ 5',
            'friday'    => 'Thứ 6',
            'saturday'  => 'Thứ 7',
            'sunday'    => 'Chủ nhật',
        ];

        return [
            $this->row,
            $schedule->classRoom->name ?? '',
            $schedule->subject->name ?? '',
            $schedule->teacher->name ?? '',
            $dayMap[$schedule->day_of_week] ?? $schedule->day_of_week,
            $schedule->start_time,
            $schedule->end_time,
            $schedule->room,
            $schedule->semester,
            $schedule->academic_year,
        ];
    }
}
