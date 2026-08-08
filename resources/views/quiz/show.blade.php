@extends('layouts.app')
@section('page-title', $paket->judul)

@section('content')
@php $badge = $paket->tipeBadge(); @endphp

<div class="space-y-6" id="quiz-app">

  {{-- Breadcrumb + Info --}}
  <div class="flex items-center gap-2 text-sm" style="color:#6b698a;">
    <a href="{{ route('quiz.index') }}" class="hover:text-indigo-400 transition-colors flex items-center gap-1">
      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      Quiz
    </a>
    <span>/</span>
    <span style="color:#a5a3c4;">{{ $paket->judul }}</span>
  </div>

  {{-- Header --}}
  <div class="pro-card p-6">
    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
      <div class="icon-box {{ $paket->tipe === 'sumatif' ? 'icon-indigo' : ($paket->tipe === 'latihan' ? 'icon-teal' : 'icon-violet') }}"
           style="width:56px;height:56px;border-radius:16px;flex-shrink:0;">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      </div>
      <div class="flex-1">
        <div class="flex flex-wrap gap-2 mb-2">
          <span class="badge {{ $badge['color'] }}">{{ $badge['label'] }}</span>
          @if($paket->kelas)<span class="badge badge-emerald">Kelas {{ $paket->kelas }}</span>@endif
        </div>
        <h2 class="text-xl font-extrabold" style="color:#f1f0ff;">{{ $paket->judul }}</h2>
        @if($paket->deskripsi)
          <p class="text-sm mt-1" style="color:#6b698a;">{{ $paket->deskripsi }}</p>
        @endif
      </div>
      <div class="flex gap-5 text-center flex-shrink-0">
        <div>
          <div class="text-2xl font-black" style="color:#818cf8;">{{ $soals->count() }}</div>
          <div class="text-[10px] uppercase tracking-widest font-semibold" style="color:#6b698a;">Soal</div>
        </div>
        <div style="width:1px;background:rgba(120,120,255,0.15);"></div>
        <div>
          <div class="text-2xl font-black" style="color:#2dd4bf;">{{ $paket->durasi_menit }}'</div>
          <div class="text-[10px] uppercase tracking-widest font-semibold" style="color:#6b698a;">Menit</div>
        </div>
      </div>
    </div>
  </div>

  @if($soals->isEmpty())
    <div class="pro-card p-12 text-center">
      <p class="font-semibold mb-1" style="color:#a5a3c4;">Paket ini belum memiliki soal</p>
      <p class="text-sm" style="color:#6b698a;">Hubungi guru untuk melengkapi soal.</p>
    </div>
  @else

  {{-- Quiz Section --}}
  <div id="quiz-section" class="pro-card p-6">
    <div class="flex items-center justify-between mb-5">
      <h3 class="font-bold text-base" style="color:#f1f0ff;">📋 {{ $paket->judul }}</h3>
      <div id="timer" class="font-mono font-bold text-base px-4 py-2 rounded-xl"
           style="background:rgba(99,102,241,0.12); border:1px solid rgba(99,102,241,0.2); color:#a5b4fc;">
        ⏱ <span id="timer-display">{{ sprintf('%02d:00', $paket->durasi_menit) }}</span>
      </div>
    </div>

    {{-- Progress dots --}}
    <div class="flex gap-1.5 mb-6" id="progress-dots">
      @foreach($soals as $i => $s)
        <div class="flex-1 h-1.5 rounded-full progress-dot" data-index="{{ $i }}"
             style="background:rgba(255,255,255,0.08);"></div>
      @endforeach
    </div>

    <form id="quiz-form">
      @csrf
      @foreach($soals as $i => $soal)
        <div class="mb-6 p-5 rounded-xl" id="soal-{{ $i }}"
             style="border:1px solid rgba(120,120,255,0.12); background:rgba(20,20,50,0.4);">
          <div class="flex gap-3 mb-4">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-bold text-white flex-shrink-0"
                  style="background:linear-gradient(135deg,#6366f1,#2dd4bf);">{{ $i+1 }}</span>
            <p class="font-semibold leading-relaxed pt-1" style="color:#f1f0ff;">{!! $soal->pertanyaan !!}</p>
          </div>
          <div class="space-y-2 ml-11">
            @foreach($soal->opsi as $j => $opsi)
              <label class="quiz-option flex items-center gap-3 p-3 rounded-xl cursor-pointer transition-all"
                     style="border:1px solid rgba(120,120,255,0.12);">
                <input type="radio" name="jawaban[{{ $i }}]" value="{{ $j }}"
                       class="sr-only quiz-radio" data-index="{{ $i }}">
                <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold flex-shrink-0 option-indicator"
                      style="border:2px solid rgba(120,120,255,0.25); color:#6b698a;">
                  {{ ['A','B','C','D'][$j] }}
                </span>
                <span class="text-sm" style="color:#a5a3c4;">{!! $opsi !!}</span>
              </label>
            @endforeach
          </div>
        </div>
      @endforeach

      <button type="button" id="submit-btn"
              class="w-full py-4 rounded-xl text-white font-bold text-base transition-all hover:-translate-y-1"
              style="background:linear-gradient(135deg,#6366f1,#2dd4bf);box-shadow:0 8px 25px rgba(99,102,241,0.3);">
        ✅ Kumpulkan Jawaban
      </button>
    </form>
  </div>

  {{-- Result Panel --}}
  <div id="result-panel" class="pro-card p-8 text-center hidden">
    <div class="text-5xl mb-4" id="result-emoji">🎉</div>
    <div class="text-7xl font-black mb-2" id="result-score"
         style="background:linear-gradient(135deg,#6366f1,#2dd4bf);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">0</div>
    <div class="text-xl font-bold mb-1" id="result-grade" style="color:#a5a3c4;">Grade A</div>
    <div class="mb-6 text-sm" id="result-detail" style="color:#6b698a;">0 dari 0 benar</div>
    <div class="progress-track mx-8 mb-8">
      <div id="result-bar" class="progress-fill" style="width:0%;animation:none;"></div>
    </div>
    <div id="result-breakdown" class="text-left space-y-3 mb-6"></div>
    <div class="flex gap-3 justify-center flex-wrap">
      <button onclick="window.location.reload()" class="btn-primary">🔄 Coba Lagi</button>
      <a href="{{ route('quiz.index') }}" class="btn-ghost">← Kembali ke Daftar Quiz</a>
    </div>
  </div>

  {{-- Riwayat --}}
  @if($nilaiSaya->count() > 0)
  <div class="pro-card p-6">
    <h3 class="font-bold text-sm uppercase tracking-wider mb-4 flex items-center gap-2" style="color:#a5a3c4;">
      <div class="icon-box icon-emerald" style="width:30px;height:30px;border-radius:8px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/></svg>
      </div>
      Riwayat Pengerjaan
    </h3>
    <div class="space-y-2">
      @foreach($nilaiSaya->take(5) as $n)
        <div class="flex items-center gap-3 p-3 rounded-xl" style="background:rgba(255,255,255,0.03); border:1px solid rgba(120,120,255,0.1);">
          <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white font-black text-sm flex-shrink-0"
               style="background:linear-gradient(135deg,{{ $n->skor>=80 ? '#10b981,#059669' : ($n->skor>=60 ? '#f59e0b,#d97706' : '#ef4444,#b91c1c') }});">
            {{ $n->skor }}
          </div>
          <div class="flex-1">
            <div class="font-semibold text-sm" style="color:#f1f0ff;">{{ $n->benar }}/{{ $n->total_soal }} benar · Grade {{ $n->grade }}</div>
            <div class="text-xs" style="color:#6b698a;">{{ $n->created_at->format('d M Y, H:i') }}</div>
          </div>
          <span class="badge {{ $n->skor >= 70 ? 'badge-emerald' : 'badge-amber' }}">{{ $n->skor >= 70 ? 'Lulus' : 'Coba Lagi' }}</span>
        </div>
      @endforeach
    </div>
  </div>
  @endif

  @endif
</div>

@push('scripts')
<script>
const CSRF        = '{{ csrf_token() }}';
const SUBMIT_URL  = '{{ route("quiz.submit", $paket) }}';
const TIMER_SECS  = {{ $paket->durasi_menit * 60 }};
let secondsLeft   = TIMER_SECS;
let timerInterval = null;
let submitted     = false;

function startTimer() {
  timerInterval = setInterval(() => {
    secondsLeft--;
    const m = Math.floor(secondsLeft / 60).toString().padStart(2,'0');
    const s = (secondsLeft % 60).toString().padStart(2,'0');
    document.getElementById('timer-display').textContent = `${m}:${s}`;
    const pct = secondsLeft / TIMER_SECS;
    const el  = document.getElementById('timer');
    if (pct < 0.25) {
      el.style.background = 'rgba(239,68,68,0.15)';
      el.style.borderColor= 'rgba(239,68,68,0.3)';
      el.style.color      = '#f87171';
    }
    if (secondsLeft <= 0) { clearInterval(timerInterval); submitQuiz(); }
  }, 1000);
}

document.querySelectorAll('.quiz-radio').forEach(radio => {
  radio.addEventListener('change', () => {
    const i = radio.dataset.index;
    document.querySelectorAll(`[data-index="${i}"]`).forEach(r => {
      const lbl = r.closest('label');
      const ind = lbl.querySelector('.option-indicator');
      lbl.style.background   = '';
      lbl.style.borderColor  = 'rgba(120,120,255,0.12)';
      ind.style.background   = '';
      ind.style.borderColor  = 'rgba(120,120,255,0.25)';
      ind.style.color        = '#6b698a';
    });
    const lbl = radio.closest('label');
    const ind = lbl.querySelector('.option-indicator');
    lbl.style.background  = 'rgba(99,102,241,0.1)';
    lbl.style.borderColor = 'rgba(99,102,241,0.35)';
    ind.style.background  = '#6366f1';
    ind.style.borderColor = '#6366f1';
    ind.style.color       = '#fff';
    const dot = document.querySelector(`.progress-dot[data-index="${i}"]`);
    if (dot) { dot.style.background = 'linear-gradient(90deg,#6366f1,#2dd4bf)'; }
  });
});

document.getElementById('submit-btn')?.addEventListener('click', submitQuiz);

async function submitQuiz() {
  if (submitted) return;
  submitted = true;
  clearInterval(timerInterval);
  const btn = document.getElementById('submit-btn');
  if (btn) { btn.disabled = true; btn.textContent = '⏳ Menilai...'; }

  const form = document.getElementById('quiz-form');
  const data = {};
  new FormData(form).forEach((v, k) => { data[k] = v; });

  const jawaban = {};
  Object.keys(data).forEach(k => {
    const m = k.match(/jawaban\[(\d+)\]/);
    if (m) jawaban[m[1]] = data[k];
  });

  try {
    const res = await fetch(SUBMIT_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
      body: JSON.stringify({ jawaban })
    });
    const result = await res.json();
    showResult(result);
  } catch (e) {
    alert('Gagal mengirim. Coba lagi.');
    submitted = false;
    if (btn) { btn.disabled = false; btn.textContent = '✅ Kumpulkan Jawaban'; }
  }
}

function showResult(r) {
  document.getElementById('quiz-section').classList.add('hidden');
  const panel = document.getElementById('result-panel');
  panel.classList.remove('hidden');
  document.getElementById('result-score').textContent = r.skor;
  document.getElementById('result-grade').textContent = `Grade ${r.grade}`;
  document.getElementById('result-detail').textContent = `${r.benar} dari ${r.total} soal benar`;
  document.getElementById('result-emoji').textContent = r.skor>=80?'🎉':r.skor>=60?'😊':'😅';
  setTimeout(() => { document.getElementById('result-bar').style.width = r.skor+'%'; }, 200);

  const bd = document.getElementById('result-breakdown');
  bd.innerHTML = r.detail.map((d,i) => `
    <div class="p-4 rounded-xl" style="background:${d.is_benar ? 'rgba(52,211,153,0.08)' : 'rgba(248,113,113,0.08)'}; border:1px solid ${d.is_benar ? 'rgba(52,211,153,0.2)' : 'rgba(248,113,113,0.2)'};">
      <div class="flex gap-2 mb-1">
        <span class="text-base">${d.is_benar ? '✅' : '❌'}</span>
        <p class="font-semibold text-sm" style="color:#f1f0ff;">Soal ${i+1}: ${d.soal}</p>
      </div>
      ${!d.is_benar && d.penjelasan ? `<p class="text-xs ml-7" style="color:#a5a3c4;">💡 ${d.penjelasan}</p>` : ''}
    </div>
  `).join('');
}

startTimer();
</script>
@endpush
@endsection
