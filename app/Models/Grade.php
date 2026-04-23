<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'subject_id',
        'midterm_score',
        'final_score',
        'average_score',
        'semester',
        'academic_year',
        'teacher_id',
    ];

    protected function casts(): array
    {
        return [
            'midterm_score' => 'decimal:1',
            'final_score' => 'decimal:1',
            'average_score' => 'decimal:1',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (Grade $grade) {
            if ($grade->midterm_score !== null && $grade->final_score !== null) {
                $grade->average_score = round($grade->midterm_score * 0.4 + $grade->final_score * 0.6, 1);
            }
        });
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
