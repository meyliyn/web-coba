<?php

namespace App\Http\Controllers;

use App\Models\QuizPaket;
use App\Models\Soal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizPaketController extends Controller
{
    /** Daftar paket quiz milik guru */
    public function index()
    {
        $pakets = QuizPaket::where('guru_id', Auth::id())
            ->withCount('soals')
            ->latest()
            ->get();

        return view('quiz.guru.index', compact('pakets'));
    }

    /** Form buat paket baru */
    public function create()
    {
        return view('quiz.guru.create');
    }

    /** Simpan paket baru beserta soal-soalnya */
    public function store(Request $request)
    {
        $request->validate([
            'judul'        => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
            'tipe'         => 'required|in:sumatif,latihan,ulangan',
            'durasi_menit' => 'required|integer|min:5|max:180',
            'kelas'        => 'nullable|in:X,XI,XII',
            'soals'        => 'required|array|min:1',
            'soals.*.pertanyaan'   => 'required|string',
            'soals.*.opsi'         => 'required|array|min:2',
            'soals.*.jawaban_benar'=> 'required|integer|min:0',
            'soals.*.penjelasan'   => 'nullable|string',
        ]);

        $paket = QuizPaket::create([
            'guru_id'      => Auth::id(),
            'judul'        => $request->judul,
            'deskripsi'    => $request->deskripsi,
            'tipe'         => $request->tipe,
            'durasi_menit' => $request->durasi_menit,
            'kelas'        => $request->kelas,
            'is_published' => false,
        ]);

        foreach ($request->soals as $i => $s) {
            Soal::create([
                'quiz_paket_id' => $paket->id,
                'tipe'          => $paket->tipe,
                'nomor'         => $i + 1,
                'pertanyaan'    => $s['pertanyaan'],
                'opsi'          => $s['opsi'],
                'jawaban_benar' => (int)$s['jawaban_benar'],
                'penjelasan'    => $s['penjelasan'] ?? null,
            ]);
        }

        return redirect()->route('guru.quiz.index')
            ->with('success', 'Paket quiz "' . $paket->judul . '" berhasil dibuat!');
    }

    /** Form edit paket */
    public function edit(QuizPaket $paket)
    {
        $this->authorizeGuru($paket);
        $soals = $paket->soals;
        return view('quiz.guru.edit', compact('paket', 'soals'));
    }

    /** Update paket dan soal */
    public function update(Request $request, QuizPaket $paket)
    {
        $this->authorizeGuru($paket);

        $request->validate([
            'judul'        => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
            'tipe'         => 'required|in:sumatif,latihan,ulangan',
            'durasi_menit' => 'required|integer|min:5|max:180',
            'kelas'        => 'nullable|in:X,XI,XII',
            'soals'        => 'required|array|min:1',
            'soals.*.pertanyaan'   => 'required|string',
            'soals.*.opsi'         => 'required|array|min:2',
            'soals.*.jawaban_benar'=> 'required|integer|min:0',
            'soals.*.penjelasan'   => 'nullable|string',
        ]);

        $paket->update([
            'judul'        => $request->judul,
            'deskripsi'    => $request->deskripsi,
            'tipe'         => $request->tipe,
            'durasi_menit' => $request->durasi_menit,
            'kelas'        => $request->kelas,
        ]);

        // Hapus soal lama & buat ulang
        $paket->soals()->delete();
        foreach ($request->soals as $i => $s) {
            Soal::create([
                'quiz_paket_id' => $paket->id,
                'tipe'          => $paket->tipe,
                'nomor'         => $i + 1,
                'pertanyaan'    => $s['pertanyaan'],
                'opsi'          => $s['opsi'],
                'jawaban_benar' => (int)$s['jawaban_benar'],
                'penjelasan'    => $s['penjelasan'] ?? null,
            ]);
        }

        return redirect()->route('guru.quiz.index')
            ->with('success', 'Paket quiz berhasil diperbarui!');
    }

    /** Hapus paket */
    public function destroy(QuizPaket $paket)
    {
        $this->authorizeGuru($paket);
        $judul = $paket->judul;
        $paket->delete();
        return redirect()->route('guru.quiz.index')
            ->with('success', "Paket quiz \"$judul\" berhasil dihapus.");
    }

    /** Toggle published/draft */
    public function togglePublish(QuizPaket $paket)
    {
        $this->authorizeGuru($paket);
        $paket->update(['is_published' => !$paket->is_published]);
        $status = $paket->is_published ? 'dipublish' : 'dijadikan draft';
        return redirect()->route('guru.quiz.index')
            ->with('success', "Paket quiz berhasil $status.");
    }

    private function authorizeGuru(QuizPaket $paket): void
    {
        if ($paket->guru_id !== Auth::id()) {
            abort(403);
        }
    }
}
