@extends('layouts.app')

@section('title', 'Sửa Điểm')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('grades.index') }}">Điểm</a></li>
    <li class="breadcrumb-item active">Sửa</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2" style="color: #F59E0B;"></i>Sửa Điểm</h5>
            </div>
            <div class="card-body p-4">
                {{-- Thông tin sinh viên --}}
                <div class="alert" style="background-color: #EFF6FF; border: 1px solid #BFDBFE;">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Sinh viên:</strong> {{ $grade->student->student_code ?? '' }} - {{ $grade->student->full_name ?? '' }}
                        </div>
                        <div class="col-md-6">
                            <strong>Môn học:</strong> {{ $grade->subject->name ?? '' }}
                        </div>
                    </div>
                </div>

                <form action="{{ route('grades.update', $grade->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="student_id" value="{{ $grade->student_id }}">
                    <input type="hidden" name="subject_id" value="{{ $grade->subject_id }}">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="midterm_score" class="form-label fw-semibold">Điểm giữa kỳ <span class="text-danger">*</span></label>
                            <input type="number" name="midterm_score" id="midterm_score" class="form-control @error('midterm_score') is-invalid @enderror" value="{{ old('midterm_score', $grade->midterm_score) }}" step="0.1" min="0" max="10">
                            @error('midterm_score')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="final_score" class="form-label fw-semibold">Điểm cuối kỳ <span class="text-danger">*</span></label>
                            <input type="number" name="final_score" id="final_score" class="form-control @error('final_score') is-invalid @enderror" value="{{ old('final_score', $grade->final_score) }}" step="0.1" min="0" max="10">
                            @error('final_score')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="semester" class="form-label fw-semibold">Học kỳ <span class="text-danger">*</span></label>
                            <input type="text" name="semester" id="semester" class="form-control @error('semester') is-invalid @enderror" value="{{ old('semester', $grade->semester) }}" placeholder="VD: HK1, HK2">
                            @error('semester')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="academic_year" class="form-label fw-semibold">Năm học <span class="text-danger">*</span></label>
                            <input type="text" name="academic_year" id="academic_year" class="form-control @error('academic_year') is-invalid @enderror" value="{{ old('academic_year', $grade->academic_year) }}" placeholder="VD: 2024-2025">
                            @error('academic_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn text-white" style="background-color: #F59E0B;">
                            <i class="bi bi-check-lg me-1"></i>Cập nhật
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
