<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nilai extends Model
{
    protected $fillable = [
        'user_id', 'quiz_paket_id', 'tipe', 'skor',
        'total_soal', 'benar', 'grade', 'jawaban',
    ];

    protected $casts = [
        'jawaban' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function quizPaket(): BelongsTo
    {
        return $this->belongsTo(QuizPaket::class, 'quiz_paket_id');
    }

    public function getGradeAttribute(): string
    {
        if ($this->skor >= 90) return 'A';
        if ($this->skor >= 80) return 'B';
        if ($this->skor >= 70) return 'C';
        if ($this->skor >= 60) return 'D';
        return 'E';
    }
}
