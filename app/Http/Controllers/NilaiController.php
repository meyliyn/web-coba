<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\User;

class NilaiController extends Controller
{
    public function index()
    {
        $semua = Nilai::with('user')
            ->orderByDesc('created_at')
            ->paginate(20);

        $murid = User::where('role', 'murid')
            ->withCount('nilais')
            ->withAvg('nilais', 'skor')
            ->orderBy('name')
            ->get();

        return view('nilai.index', compact('semua', 'murid'));
    }
}
