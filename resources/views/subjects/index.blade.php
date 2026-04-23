@extends('layouts.app')

@section('title', 'Quản lý Môn học')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Môn học</li>
@endsection

@section('content')
@php
    $currentSort = request('sort_by');
    $currentOrder = request('sort_order', 'asc');
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-book me-2" style="color: #2563EB;"></i>Quản lý Môn học</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('subjects.export') }}" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i>Xuất Excel
        </a>
        <a href="{{ route('subjects.create') }}" class="btn text-white" style="background-color: #2563EB;">
            <i class="bi bi-plus-lg me-1"></i>Thêm môn học
        </a>
    </div>
</div>

{{-- Filter --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('subjects.index') }}" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-semibold">Tìm kiếm</label>
                <input type="text" name="search" class="form-control" placeholder="Tên hoặc mã môn học..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Khoa</label>
                <select name="department_id" class="form-select">
                    <option value="">-- Tất cả khoa --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn text-white" style="background-color: #2563EB;">
                    <i class="bi bi-search me-1"></i>Lọc
                </button>
                <a href="{{ route('subjects.index') }}" class="btn btn-outline-secondary">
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
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'code', 'sort_order' => ($currentSort == 'code' && $currentOrder == 'asc') ? 'desc' : 'asc']) }}" class="text-decoration-none text-muted">
                                Mã môn
                                @if($currentSort == 'code')
                                    <i class="bi bi-arrow-{{ $currentOrder == 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'name', 'sort_order' => ($currentSort == 'name' && $currentOrder == 'asc') ? 'desc' : 'asc']) }}" class="text-decoration-none text-muted">
                                Tên môn
                                @if($currentSort == 'name')
                                    <i class="bi bi-arrow-{{ $currentOrder == 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'credits', 'sort_order' => ($currentSort == 'credits' && $currentOrder == 'asc') ? 'desc' : 'asc']) }}" class="text-decoration-none text-muted">
                                Số tín chỉ
                                @if($currentSort == 'credits')
                                    <i class="bi bi-arrow-{{ $currentOrder == 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th>Khoa</th>
                        <th>Mô tả</th>
                        <th class="text-center" style="width: 120px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subjects as $index => $subject)
                        <tr>
                            <td class="ps-3">{{ $subjects->firstItem() + $index }}</td>
                            <td><span class="badge text-white" style="background-color: #2563EB;">{{ $subject->code }}</span></td>
                            <td class="fw-semibold">{{ $subject->name }}</td>
                            <td><span class="badge" style="background-color: #10B981; color: #fff;">{{ $subject->credits }} TC</span></td>
                            <td>{{ $subject->department->name ?? '---' }}</td>
                            <td class="text-muted">{{ Str::limit($subject->description, 50) }}</td>
                            <td class="text-center">
                                <a href="{{ route('subjects.edit', $subject->id) }}" class="btn btn-sm btn-outline-warning me-1" title="Sửa">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa môn học này?')">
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
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Không có dữ liệu môn học nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($subjects->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $subjects->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
