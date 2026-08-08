<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Support\Facades\Auth;

class MateriController extends Controller
{
    public function index()
    {
        // Murid hanya melihat materi yang dipublish
        // Guru dapat melihat semua materi
        $query = Materi::query()->with('guru');

        if (!Auth::check() || !Auth::user()->isGuru()) {
            $query->where('is_published', true);
        }

        $materis = $query->orderBy('kelas')->latest('updated_at')->get();

        $materisByKelas = $materis->groupBy(function ($item) {
            $k = strtolower(trim((string)$item->kelas));
            if ($k === 'x' || $k === '10') return '10';
            if ($k === 'xi' || $k === '11') return '11';
            if ($k === 'xii' || $k === '12') return '12';
            return $item->kelas;
        });

        // Kumpulan materi yang memiliki Video Pembelajaran Interaktif
        $videoMateris = $materis->filter(function ($item) {
            return !empty($item->video_url);
        });

        return view('materi.index', compact('materis', 'materisByKelas', 'videoMateris'));
    }

    public function show(string $id)
    {
        // Cari berdasarkan slug atau id numerik
        $materi = is_numeric($id)
            ? Materi::with('guru')->find($id)
            : Materi::with('guru')->where('slug', $id)->first();

        if (!$materi) {
            abort(404, 'Materi tidak ditemukan.');
        }

        // Siswa tidak boleh buka draft
        if ((!Auth::check() || !Auth::user()->isGuru()) && !$materi->is_published) {
            abort(403, 'Materi ini belum dipublish oleh Guru.');
        }

        return view('materi.show', compact('materi'));
    }
}
