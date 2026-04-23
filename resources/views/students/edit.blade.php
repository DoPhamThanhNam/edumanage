@extends('layouts.app')

@section('title', 'Chỉnh sửa Sinh viên')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('students.index') }}">Quản lý Sinh viên</a></li>
    <li class="breadcrumb-item active">Chỉnh sửa</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0" style="color: #1E293B; font-weight: 700;">Chỉnh sửa Sinh viên</h4>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                {{-- Cột trái --}}
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="student_code" class="form-label" style="color: #1E293B; font-weight: 500;">MSSV <span class="text-danger">*</span></label>
                        <input type="text" name="student_code" id="student_code"
                               class="form-control @error('student_code') is-invalid @enderror"
                               value="{{ old('student_code', $student->student_code) }}" placeholder="Nhập mã số sinh viên">
                        @error('student_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="full_name" class="form-label" style="color: #1E293B; font-weight: 500;">Họ tên <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" id="full_name"
                               class="form-control @error('full_name') is-invalid @enderror"
                               value="{{ old('full_name', $student->full_name) }}" placeholder="Nhập họ và tên">
                        @error('full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label" style="color: #1E293B; font-weight: 500;">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $student->email) }}" placeholder="Nhập email">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label" style="color: #1E293B; font-weight: 500;">Số điện thoại</label>
                        <input type="text" name="phone" id="phone"
                               class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $student->phone) }}" placeholder="Nhập số điện thoại">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Cột phải --}}
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label" style="color: #1E293B; font-weight: 500;">Giới tính <span class="text-danger">*</span></label>
                        <div class="d-flex gap-4 mt-1">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" id="gender_male"
                                       value="male" {{ old('gender', $student->gender) == 'male' ? 'checked' : '' }}>
                                <label class="form-check-label" for="gender_male">Nam</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" id="gender_female"
                                       value="female" {{ old('gender', $student->gender) == 'female' ? 'checked' : '' }}>
                                <label class="form-check-label" for="gender_female">Nữ</label>
                            </div>
                        </div>
                        @error('gender')
                            <div class="text-danger" style="font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="date_of_birth" class="form-label" style="color: #1E293B; font-weight: 500;">Ngày sinh</label>
                        <input type="date" name="date_of_birth" id="date_of_birth"
                               class="form-control @error('date_of_birth') is-invalid @enderror"
                               value="{{ old('date_of_birth', $student->date_of_birth) }}">
                        @error('date_of_birth')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="class_id" class="form-label" style="color: #1E293B; font-weight: 500;">Lớp <span class="text-danger">*</span></label>
                        <select name="class_id" id="class_id"
                                class="form-select @error('class_id') is-invalid @enderror">
                            <option value="">-- Chọn lớp --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ old('class_id', $student->class_id) == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('class_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label" style="color: #1E293B; font-weight: 500;">Trạng thái <span class="text-danger">*</span></label>
                        <select name="status" id="status"
                                class="form-select @error('status') is-invalid @enderror">
                            <option value="active" {{ old('status', $student->status) == 'active' ? 'selected' : '' }}>Đang học</option>
                            <option value="inactive" {{ old('status', $student->status) == 'inactive' ? 'selected' : '' }}>Nghỉ học</option>
                            <option value="graduated" {{ old('status', $student->status) == 'graduated' ? 'selected' : '' }}>Đã tốt nghiệp</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Full width --}}
                <div class="col-12">
                    <div class="mb-3">
                        <label for="address" class="form-label" style="color: #1E293B; font-weight: 500;">Địa chỉ</label>
                        <textarea name="address" id="address" rows="2"
                                  class="form-control @error('address') is-invalid @enderror"
                                  placeholder="Nhập địa chỉ">{{ old('address', $student->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-2">
                <button type="submit" class="btn text-white" style="background-color: #2563EB;">
                    <i class="bi bi-check-lg me-1"></i> Lưu
                </button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Quay lại
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
