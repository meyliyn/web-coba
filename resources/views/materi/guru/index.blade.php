@extends('layouts.app')
@section('page-title', 'Kelola Materi Pelajaran')

@section('content')
<div class="space-y-6">

  {{-- Hero Header --}}
  <div class="hero-banner p-7 relative overflow-hidden">
    <div class="hero-orb" style="width:140px;height:140px;right:-10px;top:-20px;"></div>
    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <div class="mb-2"><span class="badge badge-amber">👨‍🏫 Panel Guru</span></div>
        <h2 class="text-2xl font-extrabold tracking-tight text-white">Kelola & Publikasi Materi</h2>
        <p class="text-sm mt-1" style="color:rgba(165,163,196,0.85);">
          Buat, ubah isi konten, dan atur publikasi materi kimia agar dapat dipelajari oleh siswa
        </p>
      </div>
      <a href="{{ route('guru.materi.create') }}" class="btn-primary flex-shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Materi Baru
      </a>
    </div>
  </div>

  {{-- Stats Row --}}
  <div class="grid grid-cols-3 gap-4">
    <div class="pro-card p-5 text-center">
      <div class="text-3xl font-black mb-1 stat-number" style="color:#818cf8;">{{ $materis->count() }}</div>
      <div class="text-xs font-semibold uppercase tracking-wider" style="color:#6b698a;">Total Materi</div>
    </div>
    <div class="pro-card p-5 text-center">
      <div class="text-3xl font-black mb-1 stat-number" style="color:#34d399;">{{ $materis->where('is_published', true)->count() }}</div>
      <div class="text-xs font-semibold uppercase tracking-wider" style="color:#6b698a;">Dipublikasi (Aktif)</div>
    </div>
    <div class="pro-card p-5 text-center">
      <div class="text-3xl font-black mb-1 stat-number" style="color:#fbbf24;">{{ $materis->where('is_published', false)->count() }}</div>
      <div class="text-xs font-semibold uppercase tracking-wider" style="color:#6b698a;">Draft (Disembunyikan)</div>
    </div>
  </div>

  {{-- Materi List --}}
  @if($materis->isEmpty())
    <div class="pro-card p-14 text-center">
      <div class="w-20 h-20 rounded-2xl mx-auto mb-5 flex items-center justify-center"
           style="background:rgba(99,102,241,0.1); border:1px solid rgba(99,102,241,0.2);">
        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="color:#6366f1;"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
      </div>
      <h3 class="text-lg font-bold mb-2" style="color:#f1f0ff;">Belum Ada Materi</h3>
      <p class="text-sm mb-6" style="color:#6b698a;">Tambahkan materi kimia pertama Anda untuk dibagikan kepada siswa</p>
      <a href="{{ route('guru.materi.create') }}" class="btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Materi Baru
      </a>
    </div>
  @else
    <div class="space-y-3">
      @foreach($materis as $m)
        <div class="pro-card p-5 flex flex-col sm:flex-row sm:items-center gap-4">
          {{-- Icon / Avatar --}}
          <div class="icon-box icon-indigo" style="flex-shrink:0;width:52px;height:52px;border-radius:14px;font-size:24px;">
            {{ $m->icon ?? '📚' }}
          </div>

          {{-- Info --}}
          <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2 mb-1.5">
              <h4 class="font-bold text-base" style="color:#f1f0ff;">{{ $m->judul }}</h4>
              <span class="badge {{ $m->kelas_badge_class }}">{{ $m->kelas_display }}</span>

              {{-- Published status --}}
              @if($m->is_published)
                <span class="badge badge-teal flex items-center gap-1.5">
                  <span class="w-1.5 h-1.5 rounded-full bg-teal-400 inline-block animate-pulse"></span>
                  Dipublikasi (Siswa Dapat Melihat)
                </span>
              @else
                <span class="badge flex items-center gap-1.5" style="background:rgba(255,255,255,0.05); border-color:rgba(255,255,255,0.1); color:#6b698a;">
                  <span class="w-1.5 h-1.5 rounded-full bg-gray-500 inline-block"></span>
                  Draft (Hanya Guru)
                </span>
              @endif

              @if($m->simulasi_key)
                <span class="badge badge-emerald">⚡ Simulasi Interaktif</span>
              @endif
            </div>

            @if($m->deskripsi)
              <p class="text-sm truncate mb-2" style="color:#6b698a;">{{ $m->deskripsi }}</p>
            @endif

            <div class="flex items-center gap-4 text-xs font-semibold" style="color:#6b698a;">
              <span>📑 {{ count($m->sections ?? []) }} Bagian Materi</span>
              <span>📌 {{ count($m->sub ?? []) }} Sub-topik</span>
              <span>🕒 Diperbarui {{ $m->updated_at->diffForHumans() }}</span>
            </div>
          </div>

          {{-- Actions --}}
          <div class="flex items-center gap-2 flex-shrink-0">
            {{-- Preview / View --}}
            <a href="{{ route('materi.show', $m->slug) }}" target="_blank"
               class="btn-ghost text-xs px-3 py-2" title="Lihat Tampilan Siswa">
              👁️ Lihat
            </a>

            {{-- Toggle Publish --}}
            <form action="{{ route('guru.materi.toggle', $m) }}" method="POST">
              @csrf
              <button type="submit"
                      class="btn-ghost text-xs px-3 py-2"
                      style="{{ $m->is_published ? 'border-color:rgba(239,68,68,0.2);color:#f87171;' : 'border-color:rgba(52,211,153,0.3);color:#34d399;' }}">
                {{ $m->is_published ? '🚫 Unpublish' : '🚀 Publish' }}
              </button>
            </form>

            {{-- Edit --}}
            <a href="{{ route('guru.materi.edit', $m) }}"
               class="btn-primary text-xs px-3.5 py-2">
              ✏️ Edit Isi
            </a>

            {{-- Delete --}}
            <form action="{{ route('guru.materi.destroy', $m) }}" method="POST"
                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus materi \'{{ $m->judul }}\'?');">
              @csrf
              @method('DELETE')
              <button type="submit"
                      class="p-2 rounded-xl text-slate-500 hover:text-rose-400 hover:bg-rose-500/10 transition-colors"
                      title="Hapus Materi">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
              </button>
            </form>
          </div>
        </div>
      @endforeach
    </div>
  @endif

</div>
@endsection
