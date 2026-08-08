<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizPaket extends Model
{
    protected $fillable = [
        'guru_id', 'judul', 'deskripsi', 'tipe',
        'durasi_menit', 'kelas', 'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    /** Guru yang membuat paket */
    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    /** Soal-soal dalam paket ini */
    public function soals(): HasMany
    {
        return $this->hasMany(Soal::class, 'quiz_paket_id')->orderBy('nomor');
    }

    /** Badge warna berdasarkan tipe */
    public function tipeBadge(): array
    {
        return match($this->tipe) {
            'latihan'  => ['label' => 'Latihan',  'color' => 'badge-teal'],
            'ulangan'  => ['label' => 'Ulangan',  'color' => 'badge-violet'],
            default    => ['label' => 'Sumatif',  'color' => 'badge-indigo'],
        };
    }
}
