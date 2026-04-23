<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->decimal('midterm_score', 4, 1)->nullable();
            $table->decimal('final_score', 4, 1)->nullable();
            $table->decimal('average_score', 4, 1)->nullable();
            $table->string('semester', 20);
            $table->string('academic_year', 20);
            $table->foreignId('teacher_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->unique(['student_id', 'subject_id', 'semester', 'academic_year'], 'grades_unique_student_subject_semester_year');
            $table->index('student_id');
            $table->index('subject_id');
            $table->index('teacher_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
