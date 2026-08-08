@extends('layouts.app')
@section('page-title', 'Manajemen Quiz')

@section('content')
<div class="space-y-6">

  {{-- Header --}}
  <div class="hero-banner p-7 relative overflow-hidden">
    <div class="hero-orb" style="width:140px;height:140px;right:-10px;top:-20px;"></div>
    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <div class="mb-2"><span class="badge badge-amber">👨‍🏫 Panel Guru</span></div>
        <h2 class="text-2xl font-extrabold tracking-tight text-white">Kelola Paket Quiz</h2>
        <p class="text-sm mt-1" style="color:rgba(165,163,196,0.85);">
          Buat, edit, dan publish quiz untuk siswa — kontrol penuh ada di tangan Anda
        </p>
      </div>
      <a href="{{ route('guru.quiz.create') }}" class="btn-primary flex-shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Buat Paket Baru
      </a>
    </div>
  </div>

  {{-- Stats Row --}}
  <div class="grid grid-cols-3 gap-4">
    <div class="pro-card p-5 text-center">
      <div class="text-3xl font-black mb-1 stat-number" style="color:#818cf8;">{{ $pakets->count() }}</div>
      <div class="text-xs font-semibold uppercase tracking-wider" style="color:#6b698a;">Total Paket</div>
    </div>
    <div class="pro-card p-5 text-center">
      <div class="text-3xl font-black mb-1 stat-number" style="color:#34d399;">{{ $pakets->where('is_published', true)->count() }}</div>
      <div class="text-xs font-semibold uppercase tracking-wider" style="color:#6b698a;">Published</div>
    </div>
    <div class="pro-card p-5 text-center">
      <div class="text-3xl font-black mb-1 stat-number" style="color:#fbbf24;">{{ $pakets->where('is_published', false)->count() }}</div>
      <div class="text-xs font-semibold uppercase tracking-wider" style="color:#6b698a;">Draft</div>
    </div>
  </div>

  {{-- Paket List --}}
  @if($pakets->isEmpty())
    <div class="pro-card p-14 text-center">
      <div class="w-20 h-20 rounded-2xl mx-auto mb-5 flex items-center justify-center"
           style="background:rgba(99,102,241,0.1); border:1px solid rgba(99,102,241,0.2);">
        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="color:#6366f1;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      </div>
      <h3 class="text-lg font-bold mb-2" style="color:#f1f0ff;">Belum Ada Paket Quiz</h3>
      <p class="text-sm mb-6" style="color:#6b698a;">Mulai buat paket quiz pertama Anda untuk siswa</p>
      <a href="{{ route('guru.quiz.create') }}" class="btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Buat Paket Quiz
      </a>
    </div>
  @else
    <div class="space-y-3">
      @foreach($pakets as $p)
        @php $badge = $p->tipeBadge(); @endphp
        <div class="pro-card p-5 flex flex-col sm:flex-row sm:items-center gap-4">
          {{-- Icon --}}
          <div class="icon-box {{ $p->tipe === 'sumatif' ? 'icon-indigo' : ($p->tipe === 'latihan' ? 'icon-teal' : 'icon-violet') }}"
               style="flex-shrink:0;width:48px;height:48px;border-radius:14px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          </div>

          {{-- Info --}}
          <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2 mb-1">
              <h4 class="font-bold text-base" style="color:#f1f0ff;">{{ $p->judul }}</h4>
              <span class="badge {{ $badge['color'] }}">{{ $badge['label'] }}</span>
              @if($p->kelas)<span class="badge badge-emerald">Kelas {{ $p->kelas }}</span>@endif

              {{-- Published status --}}
              @if($p->is_published)
                <span class="badge badge-teal">
                  <span class="w-1.5 h-1.5 rounded-full bg-teal-400 inline-block"></span>
                  Published
                </span>
              @else
                <span class="badge" style="background:rgba(255,255,255,0.05); border-color:rgba(255,255,255,0.1); color:#6b698a;">
                  <span class="w-1.5 h-1.5 rounded-full bg-gray-500 inline-block"></span>
                  Draft
                </span>
              @endif
            </div>
            @if($p->deskripsi)
              <p class="text-sm truncate mb-2" style="color:#6b698a;">{{ $p->deskripsi }}</p>
            @endif
            <div class="flex items-center gap-4 text-xs font-semibold" style="color:#6b698a;">
              <span>📝 {{ $p->soals_count }} soal</span>
              <span>⏱ {{ $p->durasi_menit }} menit</span>
              <span>🕐 {{ $p->created_at->format('d M Y') }}</span>
            </div>
          </div>

          {{-- Actions --}}
          <div class="flex items-center gap-2 flex-shrink-0">
            {{-- Toggle Publish --}}
            <form action="{{ route('guru.quiz.toggle', $p) }}" method="POST">
              @csrf
              <button type="submit"
                      class="px-3 py-2 rounded-lg text-xs font-bold transition-all"
                      style="{{ $p->is_published
                        ? 'background:rgba(251,191,36,0.12); border:1px solid rgba(251,191,36,0.25); color:#fbbf24;'
                        : 'background:rgba(52,211,153,0.12); border:1px solid rgba(52,211,153,0.25); color:#34d399;' }}"
                      title="{{ $p->is_published ? 'Jadikan Draft' : 'Publish' }}">
                {{ $p->is_published ? '📤 Unpublish' : '🚀 Publish' }}
              </button>
            </form>

            {{-- Edit --}}
            <a href="{{ route('guru.quiz.edit', $p) }}"
               class="p-2 rounded-lg transition-all"
               style="background:rgba(99,102,241,0.1); border:1px solid rgba(99,102,241,0.2); color:#818cf8;"
               title="Edit">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            </a>

            {{-- Hapus --}}
            <form action="{{ route('guru.quiz.destroy', $p) }}" method="POST"
                  onsubmit="return confirm('Hapus paket quiz \"{{ $p->judul }}\"? Semua soal akan terhapus.')">
              @csrf
              @method('DELETE')
              <button type="submit"
                      class="p-2 rounded-lg transition-all"
                      style="background:rgba(248,113,113,0.1); border:1px solid rgba(248,113,113,0.2); color:#f87171;"
                      title="Hapus">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
              </button>
            </form>
          </div>
        </div>
      @endforeach
    </div>
  @endif

</div>
@endsection
