@extends('layouts.app')
@section('page-title', 'Quiz')

@section('content')
<div class="space-y-6">

  {{-- Hero Header --}}
  <div class="hero-banner p-7 relative overflow-hidden">
    <div class="hero-orb" style="width:150px;height:150px;right:-20px;top:-20px;"></div>
    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <div class="mb-2"><span class="badge badge-indigo">📝 Quiz Interaktif</span></div>
        <h2 class="text-2xl font-extrabold tracking-tight text-white">Pilih Paket Quiz</h2>
        <p class="text-sm mt-1" style="color:rgba(165,163,196,0.85);">
          Kerjakan quiz yang telah disiapkan oleh guru &mdash; hasil tersimpan otomatis
        </p>
      </div>
      <div class="flex items-center gap-3 text-sm" style="color:#a5a3c4;">
        <div class="icon-box icon-teal" style="width:36px;height:36px;border-radius:10px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </div>
        <span class="font-semibold">{{ $pakets->count() }} paket tersedia</span>
      </div>
    </div>
  </div>

  {{-- Empty state --}}
  @if($pakets->isEmpty())
    <div class="pro-card p-14 text-center">
      <div class="w-20 h-20 rounded-2xl mx-auto mb-5 flex items-center justify-center"
           style="background:rgba(99,102,241,0.1); border:1px solid rgba(99,102,241,0.2);">
        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="color:#6366f1;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      </div>
      <h3 class="text-lg font-bold mb-2" style="color:#f1f0ff;">Belum Ada Quiz</h3>
      <p class="text-sm" style="color:#6b698a;">Guru belum mempublish paket quiz apapun. Pantau terus ya!</p>
    </div>

  @else
  {{-- Quiz Cards Grid --}}
  <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach($pakets as $p)
      @php $badge = $p->tipeBadge(); @endphp
      <a href="{{ route('quiz.show', $p) }}"
         class="pro-card p-6 block group transition-all"
         style="text-decoration:none;">

        {{-- Top: icon + badge --}}
        <div class="flex items-start justify-between mb-5">
          <div class="icon-box {{ $p->tipe === 'sumatif' ? 'icon-indigo' : ($p->tipe === 'latihan' ? 'icon-teal' : 'icon-violet') }}"
               style="width:48px;height:48px;border-radius:14px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
          </div>
          <div class="flex flex-col items-end gap-1.5">
            <span class="badge {{ $badge['color'] }}">{{ $badge['label'] }}</span>
            @if($p->kelas)
              <span class="badge badge-emerald">Kelas {{ $p->kelas }}</span>
            @endif
          </div>
        </div>

        {{-- Title & desc --}}
        <h4 class="font-bold text-base mb-1.5 group-hover:text-indigo-300 transition-colors" style="color:#f1f0ff;">
          {{ $p->judul }}
        </h4>
        @if($p->deskripsi)
          <p class="text-sm leading-relaxed mb-4 line-clamp-2" style="color:#6b698a;">{{ $p->deskripsi }}</p>
        @else
          <div class="mb-4"></div>
        @endif

        {{-- Meta info --}}
        <div class="flex items-center gap-4 text-xs font-semibold mb-5" style="color:#6b698a;">
          <span class="flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
            {{ $p->soals_count }} soal
          </span>
          <span class="flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            {{ $p->durasi_menit }} menit
          </span>
          <span class="flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            {{ $p->guru->nama ?? $p->guru->name }}
          </span>
        </div>

        {{-- CTA --}}
        <div class="flex items-center justify-between pt-4"
             style="border-top:1px solid rgba(120,120,255,0.1);">
          <span class="text-xs font-bold uppercase tracking-wider" style="color:#6366f1;">Mulai Quiz</span>
          <div class="w-8 h-8 rounded-lg flex items-center justify-center group-hover:translate-x-1 transition-transform"
               style="background:rgba(99,102,241,0.15);">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="color:#818cf8;"><polyline points="9 18 15 12 9 6"/></svg>
          </div>
        </div>
      </a>
    @endforeach
  </div>
  @endif

</div>
@endsection
