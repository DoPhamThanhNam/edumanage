@extends('layouts.app')

@section('title', 'Bảng Điểm - ' . $student->full_name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('grades.index') }}">Điểm</a></li>
    <li class="breadcrumb-item active">Bảng điểm</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-file-earmark-text me-2" style="color: #2563EB;"></i>Bảng Điểm - {{ $student->full_name }}</h4>
    <a href="{{ route('grades.export') }}" class="btn btn-outline-success">
        <i class="bi bi-file-earmark-excel me-1"></i>Xuất Excel
    </a>
</div>

{{-- Thông tin sinh viên --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <p class="mb-1 text-muted">MSSV</p>
                <p class="fw-bold" style="color: #2563EB;">{{ $student->student_code }}</p>
            </div>
            <div class="col-md-3">
                <p class="mb-1 text-muted">Họ tên</p>
                <p class="fw-bold">{{ $student->full_name }}</p>
            </div>
            <div class="col-md-3">
                <p class="mb-1 text-muted">Lớp</p>
                <p class="fw-bold">{{ $student->classRoom->name ?? '---' }}</p>
            </div>
            <div class="col-md-3">
                <p class="mb-1 text-muted">Email</p>
                <p class="fw-bold">{{ $student->email ?? '---' }}</p>
            </div>
        </div>
    </div>
</div>

{{-- Bảng điểm --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f1f5f9;">
                    <tr>
                        <th class="ps-3" style="width: 60px;">STT</th>
                        <th>Môn học</th>
                        <th class="text-center">Số TC</th>
                        <th class="text-center">Điểm GK</th>
                        <th class="text-center">Điểm CK</th>
                        <th class="text-center">Điểm TB</th>
                        <th>Học kỳ</th>
                        <th>Năm học</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($grades as $index => $grade)
                        <tr>
                            <td class="ps-3">{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $grade->subject->name ?? '---' }}</td>
                            <td class="text-center">{{ $grade->subject->credits ?? '---' }}</td>
                            <td class="text-center">{{ $grade->midterm_score ?? '---' }}</td>
                            <td class="text-center">{{ $grade->final_score ?? '---' }}</td>
                            <td class="text-center fw-bold" style="color: {{ ($grade->average_score !== null && $grade->average_score < 4.0) ? '#EF4444' : '#10B981' }};">
                                {{ $grade->average_score ?? '---' }}
                            </td>
                            <td>{{ $grade->semester }}</td>
                            <td>{{ $grade->academic_year }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Chưa có dữ liệu điểm.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tong ket --}}
    @if($grades->count() > 0)
        @php
            $totalCredits = $grades->sum(fn($g) => $g->subject->credits ?? 0);
            $weightedSum = $grades->sum(fn($g) => ($g->average_score ?? 0) * ($g->subject->credits ?? 0));
            $gpa = $totalCredits > 0 ? round($weightedSum / $totalCredits, 2) : 0;
        @endphp
        <div class="card-footer bg-white py-3">
            <div class="row text-center">
                <div class="col-md-6">
                    <p class="mb-1 text-muted">Tổng tín chỉ</p>
                    <h4 class="fw-bold" style="color: #2563EB;">{{ $totalCredits }}</h4>
                </div>
                <div class="col-md-6">
                    <p class="mb-1 text-muted">GPA (Trung bình tích lũy)</p>
                    <h4 class="fw-bold" style="color: {{ $gpa < 4.0 ? '#EF4444' : '#10B981' }};">{{ $gpa }}</h4>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="mt-3">
    <a href="{{ route('grades.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Quay lại
    </a>
</div>
@endsection
