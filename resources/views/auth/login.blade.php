@extends('layouts.auth')
@section('auth-title', 'Masuk ke ChemEdu')

@section('auth-content')
@if($errors->any())
  <div class="mb-5 p-3.5 rounded-xl text-xs flex items-center gap-2.5"
       style="background:rgba(239,68,68,0.12); border:1px solid rgba(239,68,68,0.25); color:#fca5a5; animation:formSlideIn 0.3s ease;">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="flex-shrink-0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
    <span>{{ $errors->first() }}</span>
  </div>
@endif

<form method="POST" action="{{ route('login.post') }}" class="space-y-4">
  @csrf

  {{-- Username Field --}}
  <div class="input-wrapper relative">
    <span class="input-icon">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    </span>
    <input type="text" name="username" id="login-username" placeholder="Username" value="{{ old('username') }}"
           class="auth-input @error('username') border-rose-500 @enderror" autocomplete="username" required>
  </div>

  {{-- Password Field --}}
  <div class="input-wrapper relative">
    <span class="input-icon">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
    </span>
    <input type="password" name="password" id="login-password" placeholder="Password"
           class="auth-input" autocomplete="current-password" required style="padding-right:44px;">
    <button type="button" onclick="togglePwd('login-password')"
            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 transition-colors p-1"
            title="Lihat password">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
    </button>
  </div>

  {{-- Remember me --}}
  <div class="flex items-center justify-between pt-1">
    <label class="flex items-center gap-2 text-xs cursor-pointer select-none" style="color:#a5a3c4;">
      <input type="checkbox" name="remember" class="w-4 h-4 rounded accent-indigo-500 bg-black/20 border-indigo-500/20">
      <span>Ingat sesi saya</span>
    </label>
    <a href="{{ route('register') }}" class="text-xs font-semibold hover:underline" style="color:#818cf8;">
      Belum punya akun?
    </a>
  </div>

  {{-- Submit Button --}}
  <div class="pt-2">
    <button type="submit" class="auth-btn flex items-center justify-center gap-2">
      <span>Masuk ke Pembelajaran</span>
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
    </button>
  </div>
</form>

{{-- Quick Fill Demo Section --}}
<div class="mt-6 pt-5" style="border-top:1px solid rgba(120,120,255,0.12);">
  <div class="text-[11px] font-bold uppercase tracking-wider mb-2.5 flex items-center gap-1.5" style="color:#6b698a;">
    <span>⚡</span> Akun Demo Pengujian Cepat:
  </div>
  <div class="grid grid-cols-2 gap-2.5">
    <button type="button" onclick="fillDemo('guru_demo', 'guru123')"
            class="p-2.5 rounded-xl text-left transition-all hover:scale-[1.02] flex items-center gap-2.5 group"
            style="background:rgba(251,191,36,0.06); border:1px solid rgba(251,191,36,0.18);">
      <span class="text-lg">👨‍🏫</span>
      <div>
        <div class="text-xs font-bold text-amber-300 group-hover:text-amber-200">Akun Guru</div>
        <div class="text-[10px] text-amber-400/60 font-mono">guru_demo</div>
      </div>
    </button>

    <button type="button" onclick="fillDemo('murid_demo', 'murid123')"
            class="p-2.5 rounded-xl text-left transition-all hover:scale-[1.02] flex items-center gap-2.5 group"
            style="background:rgba(45,212,191,0.06); border:1px solid rgba(45,212,191,0.18);">
      <span class="text-lg">👩‍🎓</span>
      <div>
        <div class="text-xs font-bold text-teal-300 group-hover:text-teal-200">Akun Murid</div>
        <div class="text-[10px] text-teal-400/60 font-mono">murid_demo</div>
      </div>
    </button>
  </div>
</div>

@push('auth-scripts')
<script>
function fillDemo(username, password) {
  const uInput = document.getElementById('login-username');
  const pInput = document.getElementById('login-password');
  if (uInput && pInput) {
    uInput.value = username;
    pInput.value = password;
    uInput.focus();
  }
}
</script>
@endpush
@endsection
