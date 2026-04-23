@extends('layouts.app')

@section('title', 'Quản lý Lớp')

@section('content')
@php
function classSortLink($field, $label) {
    $sortBy = request('sort_by');
    $sortOrder = request('sort_order', 'asc');
    $newOrder = ($sortBy == $field && $sortOrder == 'asc') ? 'desc' : 'asc';
    $icon = '';
    if ($sortBy == $field) {
        $icon = $sortOrder == 'asc' ? '<i class="bi bi-arrow-up"></i>' : '<i class="bi bi-arrow-down"></i>';
    }
    $params = array_merge(request()->query(), ['sort_by' => $field, 'sort_order' => $newOrder]);
    return '<a href="' . request()->url() . '?' . http_build_query($params) . '" class="text-decoration-none text-muted">' . $label . ' ' . $icon . '</a>';
}
@endphp

{{-- Toolbar --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold" style="color: #1E293B;">
        <i class="bi bi-people me-2"></i>Quản lý Lớp
    </h4>
    <div class="d-flex gap-2">
        <a href="{{ route('classes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus me-1"></i>Thêm lớp
        </a>
        <a href="{{ route('classes.export') }}" class="btn btn-success">
            <i class="bi bi-file-earmark-excel me-1"></i>Xuất Excel
        </a>
    </div>
</div>

{{-- Search bar & Filter --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('classes.index') }}">
            <div class="row g-2">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Tìm theo tên hoặc mã lớp..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="department_id" class="form-select">
                        <option value="">-- Tất cả khoa --</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>Tìm kiếm
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Data table --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr style="background-color: #F1F5F9;">
                        <th style="color: #64748B; font-weight: 600; padding: 12px 16px;">STT</th>
                        <th style="color: #64748B; font-weight: 600; padding: 12px 16px;">{!! classSortLink('code', 'Mã lớp') !!}</th>
                        <th style="color: #64748B; font-weight: 600; padding: 12px 16px;">{!! classSortLink('name', 'Tên lớp') !!}</th>
                        <th style="color: #64748B; font-weight: 600; padding: 12px 16px;">Khoa</th>
                        <th style="color: #64748B; font-weight: 600; padding: 12px 16px;">{!! classSortLink('academic_year', 'Niên khóa') !!}</th>
                        <th style="color: #64748B; font-weight: 600; padding: 12px 16px;">Số SV</th>
                        <th style="color: #64748B; font-weight: 600; padding: 12px 16px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classes as $index => $class)
                        <tr>
                            <td class="px-3 py-2">{{ $classes->firstItem() + $index }}</td>
                            <td class="px-3 py-2">
                                <span class="badge" style="background-color: #EFF6FF; color: #2563EB;">{{ $class->code }}</span>
                            </td>
                            <td class="px-3 py-2 fw-semibold">{{ $class->name }}</td>
                            <td class="px-3 py-2 text-muted">{{ $class->department->name ?? 'N/A' }}</td>
                            <td class="px-3 py-2">{{ $class->academic_year }}</td>
                            <td class="px-3 py-2">
                                <span class="badge" style="background-color: #F0FDF4; color: #10B981;">{{ $class->students_count ?? ($class->students ? $class->students->count() : 0) }}</span>
                            </td>
                            <td class="px-3 py-2">
                                <div class="d-flex gap-1">
                                    <a href="{{ route('classes.edit', $class) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('classes.destroy', $class) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Không có dữ liệu
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($classes->hasPages())
        <div class="card-footer bg-white border-top-0 d-flex justify-content-center py-3">
            {{ $classes->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
