@extends('layouts.app')
@section('page-title', 'Buat Paket Quiz')

@section('content')
<div class="space-y-6">

  {{-- Breadcrumb --}}
  <div class="flex items-center gap-2 text-sm" style="color:#6b698a;">
    <a href="{{ route('guru.quiz.index') }}" class="hover:text-indigo-400 transition-colors flex items-center gap-1">
      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      Manajemen Quiz
    </a>
    <span>/</span>
    <span style="color:#a5a3c4;">Buat Paket Baru</span>
  </div>

  <form action="{{ route('guru.quiz.store') }}" method="POST" id="create-form">
    @csrf
    <div class="grid lg:grid-cols-3 gap-6">

      {{-- Kiri: Info Paket --}}
      <div class="lg:col-span-1 space-y-4">
        <div class="pro-card p-6">
          <h3 class="font-bold text-sm uppercase tracking-wider mb-5 flex items-center gap-2" style="color:#a5a3c4;">
            <div class="icon-box icon-indigo" style="width:28px;height:28px;border-radius:8px;">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
            </div>
            Info Paket Quiz
          </h3>

          <div class="space-y-4">
            <div>
              <label class="block text-xs font-semibold mb-1.5 uppercase tracking-wider" style="color:#6b698a;">Judul Quiz *</label>
              <input type="text" name="judul" required
                     placeholder="Contoh: Ulangan Asam Basa Kelas XI"
                     value="{{ old('judul') }}"
                     class="w-full px-4 py-3 rounded-xl text-sm">
              @error('judul')<p class="text-xs mt-1" style="color:#f87171;">{{ $message }}</p>@enderror
            </div>

            <div>
              <label class="block text-xs font-semibold mb-1.5 uppercase tracking-wider" style="color:#6b698a;">Deskripsi</label>
              <textarea name="deskripsi" rows="3"
                        placeholder="Deskripsi singkat quiz ini..."
                        class="w-full px-4 py-3 rounded-xl text-sm resize-none">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold mb-1.5 uppercase tracking-wider" style="color:#6b698a;">Tipe *</label>
                <select name="tipe" class="w-full px-3 py-3 rounded-xl text-sm">
                  <option value="sumatif" {{ old('tipe')=='sumatif'?'selected':'' }}>Sumatif</option>
                  <option value="latihan" {{ old('tipe')=='latihan'?'selected':'' }}>Latihan</option>
                  <option value="ulangan" {{ old('tipe')=='ulangan'?'selected':'' }}>Ulangan</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-semibold mb-1.5 uppercase tracking-wider" style="color:#6b698a;">Kelas</label>
                <select name="kelas" class="w-full px-3 py-3 rounded-xl text-sm">
                  <option value="">Semua</option>
                  <option value="X"   {{ old('kelas')=='X'  ?'selected':'' }}>Kelas X</option>
                  <option value="XI"  {{ old('kelas')=='XI' ?'selected':'' }}>Kelas XI</option>
                  <option value="XII" {{ old('kelas')=='XII'?'selected':'' }}>Kelas XII</option>
                </select>
              </div>
            </div>

            <div>
              <label class="block text-xs font-semibold mb-1.5 uppercase tracking-wider" style="color:#6b698a;">Durasi (menit) *</label>
              <input type="number" name="durasi_menit" min="5" max="180"
                     value="{{ old('durasi_menit', 20) }}"
                     class="w-full px-4 py-3 rounded-xl text-sm">
            </div>
          </div>
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn-primary w-full justify-center py-3.5">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v14a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
          Simpan sebagai Draft
        </button>
        <a href="{{ route('guru.quiz.index') }}" class="btn-ghost w-full justify-center py-3">Batal</a>
      </div>

      {{-- Kanan: Daftar Soal --}}
      <div class="lg:col-span-2 space-y-4">
        <div class="pro-card p-6">
          <div class="flex items-center justify-between mb-5">
            <h3 class="font-bold text-sm uppercase tracking-wider flex items-center gap-2" style="color:#a5a3c4;">
              <div class="icon-box icon-teal" style="width:28px;height:28px;border-radius:8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
              </div>
              Soal-soal
            </h3>
            <button type="button" id="add-soal-btn" class="btn-ghost text-xs py-2 px-4">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
              Tambah Soal
            </button>
          </div>

          <div id="soals-container" class="space-y-4"></div>

          <div class="mt-4 text-center text-xs" style="color:#6b698a;">
            <span id="soal-count">1</span> soal ditambahkan
          </div>
        </div>
      </div>
    </div>
  </form>

</div>


@push('scripts')
<script>
let soalCount = 1;

function buildSoalHtml(idx) {
  return `
    <div class="soal-item p-5 rounded-xl" data-index="${idx}"
         style="background:rgba(20,20,50,0.5); border:1px solid rgba(120,120,255,0.15);">
      <div class="flex items-center justify-between mb-4">
        <span class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-bold text-white"
              style="background:linear-gradient(135deg,#6366f1,#2dd4bf);">${idx+1}</span>
        <button type="button" onclick="removeSoal(this)"
                class="p-1.5 rounded-lg transition-all"
                style="background:rgba(248,113,113,0.1); border:1px solid rgba(248,113,113,0.2); color:#f87171;">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>
      <div class="space-y-3">
        <div>
          <label class="text-xs font-semibold uppercase tracking-wider mb-1.5 block" style="color:#6b698a;">Pertanyaan *</label>
          <textarea name="soals[${idx}][pertanyaan]" rows="2" required
                    placeholder="Tulis pertanyaan soal di sini..."
                    class="w-full px-4 py-3 rounded-xl text-sm resize-none"></textarea>
        </div>
        <div class="grid grid-cols-1 gap-2">
          ${['A','B','C','D'].map((l,j) => `
          <div class="flex items-center gap-3">
            <label class="flex items-center gap-1.5 text-xs font-bold flex-shrink-0 cursor-pointer" style="color:#6b698a;">
              <input type="radio" name="soals[${idx}][jawaban_benar]" value="${j}" required>
              <span class="w-6 h-6 rounded-md flex items-center justify-center text-xs font-bold"
                    style="background:rgba(99,102,241,0.12); color:#818cf8;">${l}</span>
            </label>
            <input type="text" name="soals[${idx}][opsi][]" required
                   placeholder="Pilihan ${l}..."
                   class="flex-1 px-3 py-2.5 rounded-xl text-sm">
          </div>`).join('')}
        </div>
        <div>
          <label class="text-xs font-semibold uppercase tracking-wider mb-1.5 block" style="color:#6b698a;">Penjelasan (opsional)</label>
          <input type="text" name="soals[${idx}][penjelasan]"
                 placeholder="Penjelasan jawaban untuk siswa..."
                 class="w-full px-4 py-2.5 rounded-xl text-sm">
        </div>
      </div>
    </div>
  `;
}

// Init soal pertama
document.getElementById('soals-container').innerHTML = buildSoalHtml(0);
updateCount();

document.getElementById('add-soal-btn').addEventListener('click', () => {
  const container = document.getElementById('soals-container');
  const div = document.createElement('div');
  div.innerHTML = buildSoalHtml(soalCount);
  container.appendChild(div.firstElementChild);
  soalCount++;
  updateCount();
});

function removeSoal(btn) {
  const item = btn.closest('.soal-item');
  const all = document.querySelectorAll('.soal-item');
  if (all.length <= 1) { alert('Minimal harus ada 1 soal!'); return; }
  item.remove();
  reindexSoals();
  updateCount();
}

function reindexSoals() {
  document.querySelectorAll('.soal-item').forEach((item, i) => {
    item.dataset.index = i;
    // Update semua name attributes
    item.querySelectorAll('[name]').forEach(el => {
      el.name = el.name.replace(/soals\[\d+\]/, `soals[${i}]`);
    });
    // Update nomor badge
    const badge = item.querySelector('span.w-8');
    if (badge) badge.textContent = i + 1;
  });
  soalCount = document.querySelectorAll('.soal-item').length;
}

function updateCount() {
  const c = document.querySelectorAll('.soal-item').length;
  document.getElementById('soal-count').textContent = c;
}
</script>
@endpush
@endsection
