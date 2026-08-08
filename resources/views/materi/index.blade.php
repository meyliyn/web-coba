@extends('layouts.app')
@section('page-title', 'Materi & Modul Kimia SMA')

@section('content')
<div class="space-y-8">

  {{-- Hero Header --}}
  <div class="hero-banner p-7 sm:p-8 relative overflow-hidden">
    <div class="hero-orb" style="width:200px;height:200px;right:-20px;top:-20px;"></div>
    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <div class="mb-2"><span class="badge badge-indigo">📚 Modul & Media Pembelajaran</span></div>
        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">Kurikulum & Materi Kimia SMA</h2>
        <p class="text-sm mt-1.5 max-w-2xl leading-relaxed" style="color:rgba(165,163,196,0.9);">
          Pilih materi pembelajaran untuk mengakses <strong>Video Pembelajaran Interaktif</strong>, <strong>Buku Digital PDF</strong>, dan <strong>Laboratorium Virtual</strong>.
        </p>
      </div>

      @if(auth()->check() && auth()->user()->isGuru())
        <div class="flex items-center gap-3 flex-shrink-0">
          <a href="{{ route('guru.materi.index') }}" class="btn-ghost text-xs">
            ⚙️ Kelola Materi
          </a>
          <a href="{{ route('guru.materi.create') }}" class="btn-primary text-xs flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Materi Baru
          </a>
        </div>
      @else
        <div class="flex items-center gap-3 text-sm flex-shrink-0" style="color:#a5a3c4;">
          <div class="icon-box icon-teal" style="width:38px;height:38px;border-radius:12px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
          </div>
          <div>
            <div class="font-bold text-white text-sm">{{ $materis->count() }} Modul Pembelajaran</div>
            <div class="text-[11px] text-slate-400">Siap untuk dipelajari</div>
          </div>
        </div>
      @endif
    </div>
  </div>

  @php
    $kelasNames = [
      '10' => 'Kelas X (Sepuluh) — Kimia Dasar & Struktur Materi',
      '11' => 'Kelas XI (Sebelas) — Kimia Larutan & Termokimia',
      '12' => 'Kelas XII (Dua Belas) — Redoks, Elektrokimia & Organik'
    ];
  @endphp

  {{-- Modul Pembelajaran per Tingkat Kelas --}}
  @if($materis->isEmpty())
    <div class="pro-card p-14 text-center">
      <div class="w-20 h-20 rounded-2xl mx-auto mb-5 flex items-center justify-center"
           style="background:rgba(99,102,241,0.1); border:1px solid rgba(99,102,241,0.2);">
        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="color:#6366f1;"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
      </div>
      <h3 class="text-lg font-bold mb-2" style="color:#f1f0ff;">Belum Ada Materi Tersedia</h3>
      <p class="text-sm" style="color:#6b698a;">Guru belum mempublikasikan modul pembelajaran.</p>
    </div>
  @else

    @foreach($materisByKelas as $kelas => $items)
      <div class="space-y-4">
        {{-- Section Header --}}
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-3">
            <span class="badge {{ $kelas == '10' ? 'badge-indigo' : ($kelas == '11' ? 'badge-teal' : 'badge-violet') }} font-bold">
              Kelas {{ $kelas == '10' ? 'X' : ($kelas == '11' ? 'XI' : ($kelas == '12' ? 'XII' : $kelas)) }}
            </span>
            <h3 class="text-lg font-bold" style="color:#f1f0ff;">{{ $kelasNames[$kelas] ?? "Kelas $kelas" }}</h3>
          </div>
          <span class="text-xs font-semibold" style="color:#6b698a;">{{ count($items) }} topik</span>
        </div>

        {{-- Cards Grid --}}
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
          @foreach($items as $m)
            <a href="{{ route('materi.show', $m->slug) }}"
               class="pro-card p-6 block group transition-all"
               style="text-decoration:none;">

              {{-- Top: Icon + Badges --}}
              <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0 group-hover:scale-105 transition-transform"
                     style="background: linear-gradient(135deg, rgba(99,102,241,0.2), rgba(45,212,191,0.2)); border:1px solid rgba(120,120,255,0.2);">
                  {{ $m->icon ?? '📖' }}
                </div>
                <div class="flex flex-wrap items-center justify-end gap-1.5 max-w-[60%]">
                  @if($m->video_url)
                    <span class="badge badge-teal text-[10px] flex items-center gap-1">
                      <span>🎬</span> Video Interaktif
                    </span>
                  @endif
                  @if($m->pdf_file)
                    <span class="badge badge-indigo text-[10px] flex items-center gap-1">
                      <span>📄</span> Buku PDF
                    </span>
                  @endif
                  @if($m->simulasi_key)
                    <span class="badge badge-teal text-[10px] flex items-center gap-1">
                      <span>⚡</span> Lab
                    </span>
                  @endif
                  @if(!$m->is_published)
                    <span class="badge badge-amber text-[10px]">Draft</span>
                  @endif
                </div>
              </div>

              {{-- Title & Desc --}}
              <h4 class="font-bold text-base mb-2 group-hover:text-indigo-300 transition-colors" style="color:#f1f0ff;">
                {{ $m->judul }}
              </h4>

              @if($m->deskripsi)
                <p class="text-xs leading-relaxed mb-4 line-clamp-2" style="color:#6b698a;">
                  {{ $m->deskripsi }}
                </p>
              @endif

              {{-- Sub topics list --}}
              @if(!empty($m->sub) && is_array($m->sub))
                <ul class="space-y-1.5 mb-5">
                  @foreach(array_slice($m->sub, 0, 3) as $subItem)
                    <li class="text-xs flex items-center gap-2 truncate" style="color:#a5a3c4;">
                      <span class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background:#818cf8;"></span>
                      <span class="truncate">{{ $subItem }}</span>
                    </li>
                  @endforeach
                  @if(count($m->sub) > 3)
                    <li class="text-[11px] font-semibold italic pl-3.5" style="color:#818cf8;">
                      + {{ count($m->sub) - 3 }} sub-topik lainnya
                    </li>
                  @endif
                </ul>
              @else
                <div class="mb-5"></div>
              @endif

              {{-- CTA Bottom --}}
              <div class="flex items-center justify-between pt-4"
                   style="border-top:1px solid rgba(120,120,255,0.1);">
                <div class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider" style="color:#818cf8;">
                  <span>
                    @if($m->video_url && $m->pdf_file)
                      Buka Video & Buku
                    @elseif($m->video_url)
                      Tonton Video & Materi
                    @elseif($m->pdf_file)
                      Baca Buku & Materi
                    @else
                      Buka Modul Pembelajaran
                    @endif
                  </span>
                </div>
                <div class="w-7 h-7 rounded-lg flex items-center justify-center group-hover:translate-x-1 transition-transform"
                     style="background:rgba(99,102,241,0.15);">
                  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="color:#818cf8;"><polyline points="9 18 15 12 9 6"/></svg>
                </div>
              </div>

            </a>
          @endforeach
        </div>
      </div>
    @endforeach

  @endif

</div>
@endsection
