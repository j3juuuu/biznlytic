<x-guest-layout>
<h1>Welcome Back</h1>
<x-auth-session-status class="mb-4" :status="session('status')" />
<form method="POST" action="{{ route('login') }}">@csrf
    <div class="auth-field"><label for="email">Email</label><div class="auth-input-wrap"><svg viewBox="0 0 16 16" aria-hidden="true"><rect x="2" y="3" width="12" height="10" rx="2"/><path d="m3 5 5 4 5-4"/></svg><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@usahamu.com" required autofocus autocomplete="username"></div>@error('email')<div class="auth-error">{{ $message }}</div>@enderror</div>
    <div class="auth-field"><label for="password">Kata sandi</label><div class="auth-input-wrap" x-data="{ showPassword: false }"><svg viewBox="0 0 16 16" aria-hidden="true"><rect x="3" y="7" width="10" height="7" rx="2"/><path d="M5 7V5a3 3 0 0 1 6 0v2"/></svg><input id="password" x-bind:type="showPassword ? 'text' : 'password'" type="password" name="password" placeholder="Masukkan kata sandi" required autocomplete="current-password"><button class="auth-eye" type="button" aria-label="Tampilkan kata sandi" @click="showPassword = !showPassword" x-bind:aria-pressed="showPassword"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M1.5 8s2.2-4 6.5-4 6.5 4 6.5 4-2.2 4-6.5 4S1.5 8 1.5 8Z"/><circle cx="8" cy="8" r="1.7"/></svg></button></div>@error('password')<div class="auth-error">{{ $message }}</div>@enderror</div>
    <div class="auth-options"><label style="display:flex;gap:9px;align-items:center"><input type="checkbox" name="remember" style="accent-color:#e74883;width:17px;height:17px"> Ingat saya</label><a href="{{ route('password.request') }}">Lupa kata sandi?</a></div>
    <button class="auth-submit" type="submit">Masuk&nbsp; &rarr;</button>
</form>
<p class="auth-foot">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
</x-guest-layout>
