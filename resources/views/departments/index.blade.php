@extends('layouts.app')

@section('title', 'Quản lý Khoa')

@section('content')

{{-- Toolbar --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold" style="color: #1E293B;">
        <i class="bi bi-building me-2"></i>Quản lý Khoa
    </h4>
    <div class="d-flex gap-2">
        <a href="{{ route('departments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus me-1"></i>Thêm khoa
        </a>
        <a href="{{ route('departments.export') }}" class="btn btn-success">
            <i class="bi bi-file-earmark-excel me-1"></i>Xuất Excel
        </a>
    </div>
</div>

{{-- Search bar --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('departments.index') }}">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Tìm theo tên hoặc mã khoa..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>Tìm kiếm
                </button>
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
                        <th style="color: #64748B; font-weight: 600; padding: 12px 16px;">{!! sortLink('id', 'STT') !!}</th>
                        <th style="color: #64748B; font-weight: 600; padding: 12px 16px;">{!! sortLink('code', 'Mã khoa') !!}</th>
                        <th style="color: #64748B; font-weight: 600; padding: 12px 16px;">{!! sortLink('name', 'Tên khoa') !!}</th>
                        <th style="color: #64748B; font-weight: 600; padding: 12px 16px;">Mô tả</th>
                        <th style="color: #64748B; font-weight: 600; padding: 12px 16px;">Số lớp</th>
                        <th style="color: #64748B; font-weight: 600; padding: 12px 16px;">Số môn</th>
                        <th style="color: #64748B; font-weight: 600; padding: 12px 16px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $index => $department)
                        <tr>
                            <td class="px-3 py-2">{{ $departments->firstItem() + $index }}</td>
                            <td class="px-3 py-2">
                                <span class="badge" style="background-color: #EFF6FF; color: #2563EB;">{{ $department->code }}</span>
                            </td>
                            <td class="px-3 py-2 fw-semibold">{{ $department->name }}</td>
                            <td class="px-3 py-2 text-muted">{{ Str::limit($department->description, 50) }}</td>
                            <td class="px-3 py-2">
                                <span class="badge" style="background-color: #F0FDF4; color: #10B981;">{{ $department->classes_count }}</span>
                            </td>
                            <td class="px-3 py-2">
                                <span class="badge" style="background-color: #FFF7ED; color: #F59E0B;">{{ $department->subjects_count }}</span>
                            </td>
                            <td class="px-3 py-2">
                                <div class="d-flex gap-1">
                                    <a href="{{ route('departments.edit', $department) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('departments.destroy', $department) }}" method="POST" class="d-inline">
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
    @if($departments->hasPages())
        <div class="card-footer bg-white border-top-0 d-flex justify-content-center py-3">
            {{ $departments->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
