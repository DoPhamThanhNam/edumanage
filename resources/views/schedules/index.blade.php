@extends('layouts.app')

@section('title', 'Quản lý Lịch học')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Lịch học</li>
@endsection

@section('content')
@php
    $currentSort = request('sort_by');
    $currentOrder = request('sort_order', 'asc');
    $dayNames = [
        'monday' => 'Thứ 2',
        'tuesday' => 'Thứ 3',
        'wednesday' => 'Thứ 4',
        'thursday' => 'Thứ 5',
        'friday' => 'Thứ 6',
        'saturday' => 'Thứ 7',
        'sunday' => 'Chủ nhật',
    ];
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-calendar3 me-2" style="color: #2563EB;"></i>Quản lý Lịch học</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('schedules.export') }}" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i>Xuất Excel
        </a>
        <a href="{{ route('schedules.create') }}" class="btn text-white" style="background-color: #2563EB;">
            <i class="bi bi-plus-lg me-1"></i>Tạo lịch
        </a>
    </div>
</div>

{{-- Filter --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('schedules.index') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Lớp</label>
                <select name="class_id" class="form-select">
                    <option value="">-- Tất cả lớp --</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Ngày</label>
                <select name="day_of_week" class="form-select">
                    <option value="">-- Tất cả --</option>
                    @foreach($dayNames as $value => $label)
                        <option value="{{ $value }}" {{ request('day_of_week') == $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Học kỳ</label>
                <input type="text" name="search" class="form-control" placeholder="VD: HK1" value="{{ request('search') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn text-white" style="background-color: #2563EB;">
                    <i class="bi bi-search me-1"></i>Lọc
                </button>
                <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">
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
                        <th>Lớp</th>
                        <th>Môn học</th>
                        <th>Giảng viên</th>
                        <th>Thứ</th>
                        <th>Giờ bắt đầu</th>
                        <th>Giờ kết thúc</th>
                        <th>Phòng</th>
                        <th>Học kỳ</th>
                        <th>Năm học</th>
                        <th class="text-center" style="width: 120px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedules as $index => $schedule)
                        <tr>
                            <td class="ps-3">{{ $schedules->firstItem() + $index }}</td>
                            <td><span class="badge text-white" style="background-color: #2563EB;">{{ $schedule->classRoom->name ?? '---' }}</span></td>
                            <td class="fw-semibold">{{ $schedule->subject->name ?? '---' }}</td>
                            <td>{{ $schedule->teacher->name ?? '---' }}</td>
                            <td>
                                <span class="badge" style="background-color: #10B981; color: #fff;">
                                    {{ $dayNames[$schedule->day_of_week] ?? $schedule->day_of_week }}
                                </span>
                            </td>
                            <td>{{ $schedule->start_time ? \Carbon\Carbon::parse($schedule->start_time)->format('H:i') : '---' }}</td>
                            <td>{{ $schedule->end_time ? \Carbon\Carbon::parse($schedule->end_time)->format('H:i') : '---' }}</td>
                            <td>{{ $schedule->room ?? '---' }}</td>
                            <td>{{ $schedule->semester }}</td>
                            <td>{{ $schedule->academic_year }}</td>
                            <td class="text-center">
                                <a href="{{ route('schedules.edit', $schedule->id) }}" class="btn btn-sm btn-outline-warning me-1" title="Sửa">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('schedules.destroy', $schedule->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa lịch học này?')">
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
                            <td colspan="11" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Không có dữ liệu lịch học nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($schedules->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $schedules->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
