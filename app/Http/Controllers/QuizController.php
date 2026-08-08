<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\QuizPaket;
use App\Models\Soal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    /**
     * Siswa: daftar paket quiz yang dipublish
     * Guru: redirect ke halaman manajemen
     */
    public function index()
    {
        if (Auth::user()->isGuru()) {
            return redirect()->route('guru.quiz.index');
        }

        $pakets = QuizPaket::where('is_published', true)
            ->withCount('soals')
            ->with('guru')
            ->latest()
            ->get();

        return view('quiz.index', compact('pakets'));
    }

    /**
     * Halaman kerjakan quiz untuk paket tertentu
     */
    public function show(QuizPaket $paket)
    {
        // Siswa hanya bisa akses paket yang published
        if (!Auth::user()->isGuru() && !$paket->is_published) {
            abort(403, 'Quiz belum tersedia.');
        }

        $soals = $paket->soals;

        $nilaiSaya = Nilai::where('user_id', Auth::id())
            ->where('quiz_paket_id', $paket->id)
            ->orderByDesc('created_at')
            ->get();

        return view('quiz.show', compact('paket', 'soals', 'nilaiSaya'));
    }

    /**
     * Submit jawaban
     */
    public function submit(Request $request, QuizPaket $paket)
    {
        $request->validate([
            'jawaban' => 'required|array',
        ]);

        if (!Auth::user()->isGuru() && !$paket->is_published) {
            abort(403);
        }

        $soals = $paket->soals;
        $benar = 0;
        $detail = [];

        foreach ($soals as $i => $soal) {
            $userJawab = $request->jawaban[$i] ?? -1;
            $isBenar   = (int)$userJawab === $soal->jawaban_benar;
            if ($isBenar) $benar++;
            $detail[] = [
                'soal'       => $soal->pertanyaan,
                'user'       => (int)$userJawab,
                'benar'      => $soal->jawaban_benar,
                'is_benar'   => $isBenar,
                'penjelasan' => $soal->penjelasan,
            ];
        }

        $total = $soals->count();
        $skor  = $total > 0 ? round(($benar / $total) * 100) : 0;
        $grade = $skor >= 90 ? 'A' : ($skor >= 80 ? 'B' : ($skor >= 70 ? 'C' : ($skor >= 60 ? 'D' : 'E')));

        Nilai::create([
            'user_id'       => Auth::id(),
            'quiz_paket_id' => $paket->id,
            'tipe'          => $paket->tipe,
            'skor'          => $skor,
            'total_soal'    => $total,
            'benar'         => $benar,
            'grade'         => $grade,
            'jawaban'       => $detail,
        ]);

        return response()->json([
            'skor'   => $skor,
            'benar'  => $benar,
            'total'  => $total,
            'grade'  => $grade,
            'detail' => $detail,
        ]);
    }
}
