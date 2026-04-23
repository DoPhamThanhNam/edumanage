@extends('layouts.app')

@section('title', 'Quản lý Sinh viên')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Quản lý Sinh viên</li>
@endsection

@section('content')

{{-- Toolbar --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0" style="color: #1E293B; font-weight: 700;">Quản lý Sinh viên</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('students.create') }}" class="btn text-white" style="background-color: #2563EB;">
            <i class="bi bi-plus-lg me-1"></i> Thêm sinh viên
        </a>
        <a href="{{ route('students.export') }}" class="btn text-white" style="background-color: #10B981;">
            <i class="bi bi-file-earmark-excel me-1"></i> Xuất Excel
        </a>
    </div>
</div>

{{-- Filter bar --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('students.index') }}">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="text" name="search" class="form-control" style="max-width: 260px;"
                       placeholder="Tìm theo tên hoặc MSSV..." value="{{ request('search') }}">

                <select name="class_id" class="form-select" style="max-width: 200px;">
                    <option value="">Tất cả lớp</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>

                <select name="status" class="form-select" style="max-width: 180px;">
                    <option value="">Tất cả</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Đang học</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nghỉ học</option>
                    <option value="graduated" {{ request('status') == 'graduated' ? 'selected' : '' }}>Đã tốt nghiệp</option>
                </select>

                <button type="submit" class="btn text-white" style="background-color: #2563EB;">
                    <i class="bi bi-search me-1"></i> Tìm kiếm
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Bảng danh sách --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr style="background-color: #F1F5F9;">
                        <th style="color: #64748B; font-weight: 600;" class="ps-3">STT</th>
                        <th style="color: #64748B; font-weight: 600;">
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'student_code', 'sort_order' => (request('sort_by') == 'student_code' && request('sort_order', 'asc') == 'asc') ? 'desc' : 'asc']) }}" class="text-decoration-none text-muted">
                                MSSV
                                @if(request('sort_by') == 'student_code')
                                    <i class="bi bi-arrow-{{ request('sort_order', 'asc') == 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th style="color: #64748B; font-weight: 600;">
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'full_name', 'sort_order' => (request('sort_by') == 'full_name' && request('sort_order', 'asc') == 'asc') ? 'desc' : 'asc']) }}" class="text-decoration-none text-muted">
                                Họ tên
                                @if(request('sort_by') == 'full_name')
                                    <i class="bi bi-arrow-{{ request('sort_order', 'asc') == 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th style="color: #64748B; font-weight: 600;">
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'email', 'sort_order' => (request('sort_by') == 'email' && request('sort_order', 'asc') == 'asc') ? 'desc' : 'asc']) }}" class="text-decoration-none text-muted">
                                Email
                                @if(request('sort_by') == 'email')
                                    <i class="bi bi-arrow-{{ request('sort_order', 'asc') == 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th style="color: #64748B; font-weight: 600;">SĐT</th>
                        <th style="color: #64748B; font-weight: 600;">Giới tính</th>
                        <th style="color: #64748B; font-weight: 600;">Lớp</th>
                        <th style="color: #64748B; font-weight: 600;">Trạng thái</th>
                        <th style="color: #64748B; font-weight: 600;" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $index => $student)
                        <tr>
                            <td class="ps-3">{{ $students->firstItem() + $index }}</td>
                            <td style="font-weight: 500;">{{ $student->student_code }}</td>
                            <td>{{ $student->full_name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone }}</td>
                            <td>{{ $student->gender == 'male' ? 'Nam' : 'Nữ' }}</td>
                            <td>{{ $student->classRoom->name ?? '—' }}</td>
                            <td>
                                @if($student->status == 'active')
                                    <span class="badge" style="background-color: #10B981;">Đang học</span>
                                @elseif($student->status == 'inactive')
                                    <span class="badge" style="background-color: #F59E0B;">Nghỉ học</span>
                                @elseif($student->status == 'graduated')
                                    <span class="badge" style="background-color: #3B82F6;">Đã tốt nghiệp</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('students.edit', $student) }}" class="btn btn-sm" style="color: #2563EB;" title="Sửa">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Bạn có chắc chắn muốn xóa sinh viên này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="color: #EF4444;" title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4" style="color: #64748B;">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mb-0 mt-2">Không tìm thấy sinh viên nào.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($students->hasPages())
        <div class="card-footer bg-white border-top-0 d-flex justify-content-center py-3">
            {{ $students->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
