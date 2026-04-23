@extends('layouts.app')

@section('title', 'Nhập Điểm')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('grades.index') }}">Điểm</a></li>
    <li class="breadcrumb-item active">Nhập điểm</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2" style="color: #2563EB;"></i>Nhập Điểm</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('grades.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="student_id" class="form-label fw-semibold">Sinh viên <span class="text-danger">*</span></label>
                        <select name="student_id" id="student_id" class="form-select @error('student_id') is-invalid @enderror">
                            <option value="">-- Chọn sinh viên --</option>
                            @foreach($students as $s)
                                <option value="{{ $s->id }}" {{ old('student_id') == $s->id ? 'selected' : '' }}>{{ $s->student_code }} - {{ $s->full_name }}</option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="subject_id" class="form-label fw-semibold">Môn học <span class="text-danger">*</span></label>
                        <select name="subject_id" id="subject_id" class="form-select @error('subject_id') is-invalid @enderror">
                            <option value="">-- Chọn môn học --</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->code }} - {{ $subject->name }}</option>
                            @endforeach
                        </select>
                        @error('subject_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="midterm_score" class="form-label fw-semibold">Điểm giữa kỳ <span class="text-danger">*</span></label>
                            <input type="number" name="midterm_score" id="midterm_score" class="form-control @error('midterm_score') is-invalid @enderror" value="{{ old('midterm_score') }}" step="0.1" min="0" max="10" placeholder="0 - 10">
                            @error('midterm_score')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="final_score" class="form-label fw-semibold">Điểm cuối kỳ <span class="text-danger">*</span></label>
                            <input type="number" name="final_score" id="final_score" class="form-control @error('final_score') is-invalid @enderror" value="{{ old('final_score') }}" step="0.1" min="0" max="10" placeholder="0 - 10">
                            @error('final_score')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="semester" class="form-label fw-semibold">Học kỳ <span class="text-danger">*</span></label>
                            <input type="text" name="semester" id="semester" class="form-control @error('semester') is-invalid @enderror" value="{{ old('semester') }}" placeholder="VD: HK1, HK2">
                            @error('semester')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="academic_year" class="form-label fw-semibold">Năm học <span class="text-danger">*</span></label>
                            <input type="text" name="academic_year" id="academic_year" class="form-control @error('academic_year') is-invalid @enderror" value="{{ old('academic_year') }}" placeholder="VD: 2024-2025">
                            @error('academic_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn text-white" style="background-color: #2563EB;">
                            <i class="bi bi-check-lg me-1"></i>Lưu
                        </button>
                        <a href="{{ route('grades.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
