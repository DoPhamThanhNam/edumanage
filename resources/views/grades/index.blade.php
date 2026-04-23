@extends('layouts.app')

@section('title', 'Quản lý Điểm')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Điểm</li>
@endsection

@section('content')
@php
    $currentSort = request('sort_by');
    $currentOrder = request('sort_order', 'asc');
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-clipboard-data me-2" style="color: #2563EB;"></i>Quản lý Điểm</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('grades.export') }}" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i>Xuất Excel
        </a>
        <a href="{{ route('grades.create') }}" class="btn text-white" style="background-color: #2563EB;">
            <i class="bi bi-plus-lg me-1"></i>Nhập điểm
        </a>
    </div>
</div>

{{-- Filter --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('grades.index') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tìm kiếm</label>
                <input type="text" name="search" class="form-control" placeholder="Tên SV / MSSV..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Lớp</label>
                <select name="class_id" class="form-select">
                    <option value="">-- Tất cả --</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Môn học</label>
                <select name="subject_id" class="form-select">
                    <option value="">-- Tất cả --</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Học kỳ</label>
                <input type="text" name="semester" class="form-control" placeholder="VD: HK1" value="{{ request('semester') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Năm học</label>
                <input type="text" name="academic_year" class="form-control" placeholder="VD: 2024-2025" value="{{ request('academic_year') }}">
            </div>
            <div class="col-md-1 d-flex gap-2">
                <button type="submit" class="btn text-white" style="background-color: #2563EB;" title="Lọc">
                    <i class="bi bi-search"></i>
                </button>
                <a href="{{ route('grades.index') }}" class="btn btn-outline-secondary" title="Xóa lọc">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f1f5f9;">
                    <tr>
                        <th class="ps-3" style="width: 60px;">STT</th>
                        <th>MSSV</th>
                        <th>Họ tên SV</th>
                        <th>Môn học</th>
                        <th class="text-center">Điểm GK</th>
                        <th class="text-center">Điểm CK</th>
                        <th class="text-center">Điểm TB</th>
                        <th>Học kỳ</th>
                        <th>Năm học</th>
                        <th class="text-center" style="width: 120px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($grades as $index => $grade)
                        <tr>
                            <td class="ps-3">{{ $grades->firstItem() + $index }}</td>
                            <td><span class="badge text-white" style="background-color: #2563EB;">{{ $grade->student->student_code ?? '---' }}</span></td>
                            <td class="fw-semibold">{{ $grade->student->full_name ?? '---' }}</td>
                            <td>{{ $grade->subject->name ?? '---' }}</td>
                            <td class="text-center">{{ $grade->midterm_score ?? '---' }}</td>
                            <td class="text-center">{{ $grade->final_score ?? '---' }}</td>
                            <td class="text-center fw-bold" style="color: {{ ($grade->average_score !== null && $grade->average_score < 4.0) ? '#EF4444' : '#10B981' }};">
                                {{ $grade->average_score ?? '---' }}
                            </td>
                            <td>{{ $grade->semester }}</td>
                            <td>{{ $grade->academic_year }}</td>
                            <td class="text-center">
                                <a href="{{ route('grades.edit', $grade->id) }}" class="btn btn-sm btn-outline-warning me-1" title="Sửa">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('grades.destroy', $grade->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa điểm này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Không có dữ liệu điểm nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($grades->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $grades->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
