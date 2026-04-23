@extends('layouts.app')

@section('title', 'Dashboard - EduManage')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<style>
    .stat-card {
        background: #fff;
        border-radius: 10px;
        padding: 1.5rem;
        border-left: 4px solid #2563EB;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: box-shadow 0.2s;
    }

    .stat-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .stat-card .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .stat-card .stat-icon.students { background: #dbeafe; color: #2563EB; }
    .stat-card .stat-icon.classes { background: #d1fae5; color: #059669; }
    .stat-card .stat-icon.departments { background: #fef3c7; color: #d97706; }
    .stat-card .stat-icon.subjects { background: #ede9fe; color: #7c3aed; }

    .stat-card .stat-info .stat-number {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1E293B;
        line-height: 1;
    }

    .stat-card .stat-info .stat-label {
        font-size: 0.825rem;
        color: #64748B;
        margin-top: 0.25rem;
    }

    .section-card {
        background: #fff;
        border-radius: 10px;
        padding: 1.25rem 1.5rem;
        margin-top: 1.5rem;
    }

    .section-card h6 {
        font-weight: 600;
        color: #1E293B;
        margin-bottom: 1rem;
        font-size: 0.95rem;
    }

    .section-card .table {
        font-size: 0.85rem;
        margin-bottom: 0;
    }

    .section-card .table th {
        background: #F8FAFC;
        color: #64748B;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
    }

    .section-card .table td {
        vertical-align: middle;
        color: #1E293B;
        border-bottom: 1px solid #f1f5f9;
    }

    .schedule-item {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .schedule-item:last-child {
        border-bottom: none;
    }

    .schedule-time {
        background: #dbeafe;
        color: #2563EB;
        font-weight: 600;
        font-size: 0.75rem;
        padding: 0.3rem 0.6rem;
        border-radius: 6px;
        white-space: nowrap;
        min-width: 90px;
        text-align: center;
    }

    .schedule-detail .schedule-subject {
        font-weight: 600;
        color: #1E293B;
        font-size: 0.875rem;
    }

    .schedule-detail .schedule-meta {
        font-size: 0.8rem;
        color: #64748B;
        margin-top: 0.15rem;
    }

    .empty-state {
        text-align: center;
        padding: 2rem 1rem;
        color: #64748B;
    }

    .empty-state i {
        font-size: 2.5rem;
        color: #cbd5e1;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        font-size: 0.85rem;
        margin-bottom: 0;
    }
</style>

{{-- Stat Cards --}}
<div class="row g-3 mb-2">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon students">
                <i class="bi bi-person-badge"></i>
            </div>
            <div class="stat-info">
                <div class="stat-number">{{ $totalStudents ?? 0 }}</div>
                <div class="stat-label">Tổng sinh viên</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon classes">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-info">
                <div class="stat-number">{{ $totalClasses ?? 0 }}</div>
                <div class="stat-label">Tổng lớp</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon departments">
                <i class="bi bi-building"></i>
            </div>
            <div class="stat-info">
                <div class="stat-number">{{ $totalDepartments ?? 0 }}</div>
                <div class="stat-label">Tổng khoa</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon subjects">
                <i class="bi bi-book"></i>
            </div>
            <div class="stat-info">
                <div class="stat-number">{{ $totalSubjects ?? 0 }}</div>
                <div class="stat-label">Tổng môn học</div>
            </div>
        </div>
    </div>
</div>

{{-- Bottom Section --}}
<div class="row g-3">
    {{-- Recent Students --}}
    <div class="col-lg-7">
        <div class="section-card">
            <h6><i class="bi bi-person-plus me-2"></i>Sinh viên mới nhất</h6>
            @if(isset($recentStudents) && count($recentStudents) > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Mã SV</th>
                                <th>Họ tên</th>
                                <th>Lớp</th>
                                <th>Ngày tạo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentStudents as $student)
                                <tr>
                                    <td>{{ $student->student_code ?? '' }}</td>
                                    <td>{{ $student->full_name ?? '' }}</td>
                                    <td>{{ $student->classRoom->name ?? '-' }}</td>
                                    <td>{{ isset($student->created_at) ? $student->created_at->format('d/m/Y') : '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="bi bi-person-x d-block"></i>
                    <p>Chưa có dữ liệu sinh viên</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Today Schedule --}}
    <div class="col-lg-5">
        <div class="section-card">
            <h6><i class="bi bi-calendar3 me-2"></i>Lịch học hôm nay</h6>
            @if(isset($todaySchedules) && count($todaySchedules) > 0)
                @foreach($todaySchedules as $schedule)
                    <div class="schedule-item">
                        <div class="schedule-time">
                            {{ $schedule->start_time ?? '' }} - {{ $schedule->end_time ?? '' }}
                        </div>
                        <div class="schedule-detail">
                            <div class="schedule-subject">{{ $schedule->subject->name ?? '' }}</div>
                            <div class="schedule-meta">
                                <i class="bi bi-geo-alt"></i> {{ $schedule->room ?? '' }}
                                @if(isset($schedule->teacher))
                                    &middot; <i class="bi bi-person"></i> {{ $schedule->teacher->name ?? '' }}
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <i class="bi bi-calendar-x d-block"></i>
                    <p>Không có lịch học hôm nay</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
