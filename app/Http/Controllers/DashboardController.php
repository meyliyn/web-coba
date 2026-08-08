<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $nilaiTerakhir = Nilai::where('user_id', $user->id)
            ->where('tipe', 'sumatif')
            ->latest()
            ->first();

        $stats = [
            'total_quiz' => Nilai::where('user_id', $user->id)->count(),
            'rata_rata'  => Nilai::where('user_id', $user->id)->avg('skor') ?? 0,
            'tertinggi'  => Nilai::where('user_id', $user->id)->max('skor') ?? 0,
        ];

        return view('dashboard', compact('user', 'nilaiTerakhir', 'stats'));
    }
}
