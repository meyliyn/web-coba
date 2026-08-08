@extends('layouts.app')
@section('page-title', 'Rekap Nilai Siswa')

@section('content')
<div class="space-y-6">

  {{-- Header --}}
  <div class="pro-card p-6 flex items-center justify-between flex-wrap gap-4"
       style="background:linear-gradient(135deg,rgba(99,102,241,0.08),rgba(45,212,191,0.06));">
    <div class="flex items-center gap-4">
      <div class="icon-box icon-indigo" style="width:48px;height:48px;border-radius:14px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 20v-6M6 20V10M18 20V4"/></svg>
      </div>
      <div>
        <h2 class="text-xl font-bold text-white">Rekap Nilai & Analitik Siswa</h2>
        <p class="text-xs mt-0.5" style="color:#6b698a;">
          Khusus akses Guru &bull; Total: {{ $semua->total() }} pengerjaan quiz tercatat
        </p>
      </div>
    </div>
  </div>

  {{-- Per-Siswa Summary --}}
  <div class="pro-card p-6">
    <h3 class="font-bold text-sm uppercase tracking-wider mb-4 flex items-center gap-2" style="color:#a5a3c4;">
      <div class="icon-box icon-teal" style="width:28px;height:28px;border-radius:8px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      </div>
      Ringkasan Per Siswa
    </h3>

    @if($murid->isEmpty())
      <div class="text-center py-8" style="color:#6b698a;">
        <p class="text-sm">Belum ada murid yang terdaftar.</p>
      </div>
    @else
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="text-xs uppercase tracking-wider border-b" style="color:#6b698a; border-color:rgba(120,120,255,0.1);">
              <th class="text-left py-3 px-4">Nama Murid</th>
              <th class="text-left py-3 px-4">Username</th>
              <th class="text-center py-3 px-4">Jml Quiz</th>
              <th class="text-center py-3 px-4">Rata-rata</th>
              <th class="text-center py-3 px-4">Grade</th>
            </tr>
          </thead>
          <tbody class="divide-y" style="border-color:rgba(120,120,255,0.06);">
            @foreach($murid as $m)
              <tr class="transition-colors hover:bg-white/5">
                <td class="py-3.5 px-4 font-semibold text-white">{{ $m->nama ?? $m->name }}</td>
                <td class="py-3.5 px-4 text-xs font-mono" style="color:#6b698a;">{{ '@'.$m->name }}</td>
                <td class="py-3.5 px-4 text-center font-bold" style="color:#a5a3c4;">{{ $m->nilais_count }}</td>
                <td class="py-3.5 px-4 text-center">
                  @php $avg = round($m->nilais_avg_skor ?? 0); @endphp
                  <span class="font-black text-base {{ $avg >= 80 ? 'text-emerald-400' : ($avg >= 60 ? 'text-amber-400' : 'text-red-400') }}">
                    {{ $avg }}
                  </span>
                </td>
                <td class="py-3.5 px-4 text-center">
                  @php $g = $avg>=90?'A':($avg>=80?'B':($avg>=70?'C':($avg>=60?'D':'E'))); @endphp
                  <span class="badge {{ $avg>=80 ? 'badge-teal' : ($avg>=60 ? 'badge-indigo' : 'badge-pink') }}">
                    {{ $g }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

  {{-- All Scores Log --}}
  <div class="pro-card p-6">
    <h3 class="font-bold text-sm uppercase tracking-wider mb-4 flex items-center gap-2" style="color:#a5a3c4;">
      <div class="icon-box icon-indigo" style="width:28px;height:28px;border-radius:8px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
      </div>
      Riwayat Pengerjaan Quiz
    </h3>

    @if($semua->isEmpty())
      <div class="text-center py-8" style="color:#6b698a;">
        <p class="text-sm">Belum ada riwayat pengerjaan quiz.</p>
      </div>
    @else
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="text-xs uppercase tracking-wider border-b" style="color:#6b698a; border-color:rgba(120,120,255,0.1);">
              <th class="text-left py-3 px-4">Siswa</th>
              <th class="text-left py-3 px-4">Paket Quiz</th>
              <th class="text-left py-3 px-4">Tipe</th>
              <th class="text-center py-3 px-4">Skor</th>
              <th class="text-center py-3 px-4">Benar</th>
              <th class="text-left py-3 px-4">Waktu Selesai</th>
            </tr>
          </thead>
          <tbody class="divide-y" style="border-color:rgba(120,120,255,0.06);">
            @foreach($semua as $n)
              <tr class="transition-colors hover:bg-white/5">
                <td class="py-3.5 px-4">
                  <div class="font-semibold text-white text-xs">{{ $n->user->nama ?? $n->user->name }}</div>
                  <div class="text-[11px] font-mono" style="color:#6b698a;">{{ '@'.$n->user->name }}</div>
                </td>
                <td class="py-3.5 px-4">
                  <span class="text-xs font-medium text-white">
                    {{ $n->quizPaket->judul ?? 'Quiz Umum' }}
                  </span>
                </td>
                <td class="py-3.5 px-4">
                  <span class="badge {{ $n->tipe==='sumatif' ? 'badge-indigo' : ($n->tipe==='latihan' ? 'badge-teal' : 'badge-pink') }}">
                    {{ ucfirst($n->tipe) }}
                  </span>
                </td>
                <td class="py-3.5 px-4 text-center">
                  <span class="font-black text-lg {{ $n->skor>=80 ? 'text-emerald-400' : ($n->skor>=60 ? 'text-amber-400' : 'text-red-400') }}">
                    {{ $n->skor }}
                  </span>
                </td>
                <td class="py-3.5 px-4 text-center font-semibold text-xs" style="color:#a5a3c4;">
                  {{ $n->benar }}/{{ $n->total_soal }}
                </td>
                <td class="py-3.5 px-4 text-xs" style="color:#6b698a;">
                  {{ $n->created_at ? $n->created_at->format('d M Y, H:i') : '-' }}
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="mt-4">{{ $semua->links() }}</div>
    @endif
  </div>

</div>
@endsection
