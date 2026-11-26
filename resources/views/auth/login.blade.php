<x-guest-layout>
    <div class="auth-heading">
        <span class="auth-icon">👋</span>
        <h2>Selamat datang kembali</h2>
        <p>Masuk untuk mengelola daftar kontak kamu.</p>
    </div>
    <x-auth-session-status class="auth-status" :status="session('status')" />
    <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf
        <div class="auth-field">
            <label for="email">Alamat email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com">
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div class="auth-field">
            <div class="field-label-row"><label for="password">Password</label><a href="#">Lupa password?</a></div>
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <label class="remember"><input type="checkbox" name="remember"> Ingat saya di perangkat ini</label>
        <button type="submit" class="auth-submit">Masuk ke akun <span>→</span></button>
    </form>
    <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Buat akun gratis</a></p>
    <div class="guest-access"><span>Ingin melihat daftar kontak dulu?</span><a href="{{ route('kontaks.index') }}">Lanjut tanpa login →</a></div>
</x-guest-layout>
