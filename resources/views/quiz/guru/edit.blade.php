@extends('layouts.app')
@section('page-title', 'Edit Paket Quiz')

@section('content')
<div class="space-y-6">

  {{-- Breadcrumb --}}
  <div class="flex items-center gap-2 text-sm" style="color:#6b698a;">
    <a href="{{ route('guru.quiz.index') }}" class="hover:text-indigo-400 transition-colors flex items-center gap-1">
      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      Manajemen Quiz
    </a>
    <span>/</span>
    <span style="color:#a5a3c4;">Edit: {{ $paket->judul }}</span>
  </div>

  <form action="{{ route('guru.quiz.update', $paket) }}" method="POST" id="edit-form">
    @csrf
    @method('PUT')
    <div class="grid lg:grid-cols-3 gap-6">

      {{-- Kiri: Info Paket --}}
      <div class="lg:col-span-1 space-y-4">
        <div class="pro-card p-6">
          <h3 class="font-bold text-sm uppercase tracking-wider mb-5" style="color:#a5a3c4;">Info Paket Quiz</h3>
          <div class="space-y-4">
            <div>
              <label class="block text-xs font-semibold mb-1.5 uppercase tracking-wider" style="color:#6b698a;">Judul Quiz *</label>
              <input type="text" name="judul" required
                     value="{{ old('judul', $paket->judul) }}"
                     class="w-full px-4 py-3 rounded-xl text-sm">
            </div>
            <div>
              <label class="block text-xs font-semibold mb-1.5 uppercase tracking-wider" style="color:#6b698a;">Deskripsi</label>
              <textarea name="deskripsi" rows="3" class="w-full px-4 py-3 rounded-xl text-sm resize-none">{{ old('deskripsi', $paket->deskripsi) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold mb-1.5 uppercase tracking-wider" style="color:#6b698a;">Tipe *</label>
                <select name="tipe" class="w-full px-3 py-3 rounded-xl text-sm">
                  <option value="sumatif" {{ $paket->tipe=='sumatif'?'selected':'' }}>Sumatif</option>
                  <option value="latihan" {{ $paket->tipe=='latihan'?'selected':'' }}>Latihan</option>
                  <option value="ulangan" {{ $paket->tipe=='ulangan'?'selected':'' }}>Ulangan</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-semibold mb-1.5 uppercase tracking-wider" style="color:#6b698a;">Kelas</label>
                <select name="kelas" class="w-full px-3 py-3 rounded-xl text-sm">
                  <option value="">Semua</option>
                  <option value="X"   {{ $paket->kelas=='X'  ?'selected':'' }}>X</option>
                  <option value="XI"  {{ $paket->kelas=='XI' ?'selected':'' }}>XI</option>
                  <option value="XII" {{ $paket->kelas=='XII'?'selected':'' }}>XII</option>
                </select>
              </div>
            </div>
            <div>
              <label class="block text-xs font-semibold mb-1.5 uppercase tracking-wider" style="color:#6b698a;">Durasi (menit) *</label>
              <input type="number" name="durasi_menit" min="5" max="180"
                     value="{{ old('durasi_menit', $paket->durasi_menit) }}"
                     class="w-full px-4 py-3 rounded-xl text-sm">
            </div>
          </div>
        </div>

        {{-- Status Info --}}
        <div class="pro-card p-4">
          <div class="flex items-center justify-between">
            <div>
              <div class="text-xs font-semibold uppercase tracking-wider mb-1" style="color:#6b698a;">Status Saat Ini</div>
              @if($paket->is_published)
                <span class="badge badge-teal"><span class="w-1.5 h-1.5 rounded-full bg-teal-400"></span> Published</span>
              @else
                <span class="badge" style="background:rgba(255,255,255,0.05); border-color:rgba(255,255,255,0.1); color:#6b698a;"><span class="w-1.5 h-1.5 rounded-full bg-gray-500"></span> Draft</span>
              @endif
            </div>
            <form action="{{ route('guru.quiz.toggle', $paket) }}" method="POST">
              @csrf
              <button type="submit" class="text-xs font-bold px-3 py-1.5 rounded-lg transition-all"
                      style="{{ $paket->is_published ? 'background:rgba(251,191,36,0.12); color:#fbbf24; border:1px solid rgba(251,191,36,0.25);' : 'background:rgba(52,211,153,0.12); color:#34d399; border:1px solid rgba(52,211,153,0.25);' }}">
                {{ $paket->is_published ? 'Unpublish' : '🚀 Publish' }}
              </button>
            </form>
          </div>
        </div>

        <button type="submit" class="btn-primary w-full justify-center py-3.5">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v14a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>
          Simpan Perubahan
        </button>
        <a href="{{ route('guru.quiz.index') }}" class="btn-ghost w-full justify-center py-3">Batal</a>
      </div>

      {{-- Kanan: Soal-soal --}}
      <div class="lg:col-span-2 space-y-4">
        <div class="pro-card p-6">
          <div class="flex items-center justify-between mb-5">
            <h3 class="font-bold text-sm uppercase tracking-wider" style="color:#a5a3c4;">
              Soal-soal (<span id="soal-count">{{ $soals->count() }}</span>)
            </h3>
            <button type="button" id="add-soal-btn" class="btn-ghost text-xs py-2 px-4">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
              Tambah Soal
            </button>
          </div>
          <div id="soals-container" class="space-y-4"></div>
        </div>
      </div>
    </div>
  </form>

</div>

@push('scripts')
<script>
const EXISTING_SOALS = @json($soals->map(fn($s) => [
  'pertanyaan' => $s->pertanyaan,
  'opsi' => $s->opsi,
  'jawaban_benar' => $s->jawaban_benar,
  'penjelasan' => $s->penjelasan,
]));

let soalCount = 0;

function buildSoalHtml(idx, data = null) {
  const p = data?.pertanyaan ?? '';
  const opsi = data?.opsi ?? ['','','',''];
  const jb = data?.jawaban_benar ?? -1;
  const penj = data?.penjelasan ?? '';
  return `
    <div class="soal-item p-5 rounded-xl" data-index="${idx}"
         style="background:rgba(20,20,50,0.5); border:1px solid rgba(120,120,255,0.15);">
      <div class="flex items-center justify-between mb-4">
        <span class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-bold text-white"
              style="background:linear-gradient(135deg,#6366f1,#2dd4bf);">${idx+1}</span>
        <button type="button" onclick="removeSoal(this)"
                class="p-1.5 rounded-lg" style="background:rgba(248,113,113,0.1); border:1px solid rgba(248,113,113,0.2); color:#f87171;">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>
      <div class="space-y-3">
        <div>
          <label class="text-xs font-semibold uppercase tracking-wider mb-1.5 block" style="color:#6b698a;">Pertanyaan *</label>
          <textarea name="soals[${idx}][pertanyaan]" rows="2" required
                    class="w-full px-4 py-3 rounded-xl text-sm resize-none">${p}</textarea>
        </div>
        <div class="grid grid-cols-1 gap-2">
          ${['A','B','C','D'].map((l,j) => `
          <div class="flex items-center gap-3">
            <label class="flex items-center gap-1.5 text-xs font-bold flex-shrink-0 cursor-pointer" style="color:#6b698a;">
              <input type="radio" name="soals[${idx}][jawaban_benar]" value="${j}" ${jb===j?'checked':''} required>
              <span class="w-6 h-6 rounded-md flex items-center justify-center text-xs font-bold"
                    style="background:rgba(99,102,241,0.12); color:#818cf8;">${l}</span>
            </label>
            <input type="text" name="soals[${idx}][opsi][]" required
                   value="${opsi[j] ?? ''}"
                   class="flex-1 px-3 py-2.5 rounded-xl text-sm">
          </div>`).join('')}
        </div>
        <div>
          <label class="text-xs font-semibold uppercase tracking-wider mb-1.5 block" style="color:#6b698a;">Penjelasan</label>
          <input type="text" name="soals[${idx}][penjelasan]"
                 value="${penj}"
                 class="w-full px-4 py-2.5 rounded-xl text-sm">
        </div>
      </div>
    </div>
  `;
}

// Render existing soals
const container = document.getElementById('soals-container');
EXISTING_SOALS.forEach((s, i) => {
  const div = document.createElement('div');
  div.innerHTML = buildSoalHtml(i, s);
  container.appendChild(div.firstElementChild);
  soalCount++;
});
updateCount();

document.getElementById('add-soal-btn').addEventListener('click', () => {
  const div = document.createElement('div');
  div.innerHTML = buildSoalHtml(soalCount);
  container.appendChild(div.firstElementChild);
  soalCount++;
  updateCount();
});

function removeSoal(btn) {
  const all = document.querySelectorAll('.soal-item');
  if (all.length <= 1) { alert('Minimal harus ada 1 soal!'); return; }
  btn.closest('.soal-item').remove();
  reindexSoals();
  updateCount();
}

function reindexSoals() {
  document.querySelectorAll('.soal-item').forEach((item, i) => {
    item.querySelectorAll('[name]').forEach(el => {
      el.name = el.name.replace(/soals\[\d+\]/, `soals[${i}]`);
    });
    const badge = item.querySelector('span.w-8');
    if (badge) badge.textContent = i + 1;
  });
  soalCount = document.querySelectorAll('.soal-item').length;
}

function updateCount() {
  document.getElementById('soal-count').textContent = document.querySelectorAll('.soal-item').length;
}
</script>
@endpush
@endsection
