<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Soal extends Model
{
    protected $fillable = [
        'quiz_paket_id', 'tipe', 'nomor',
        'pertanyaan', 'opsi', 'jawaban_benar', 'penjelasan',
    ];

    protected $casts = [
        'opsi' => 'array',
    ];

    /** Paket quiz yang memiliki soal ini */
    public function quizPaket(): BelongsTo
    {
        return $this->belongsTo(QuizPaket::class, 'quiz_paket_id');
    }
}
