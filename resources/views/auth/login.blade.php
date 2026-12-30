{{--
    Halaman Login (resources/views/auth/login.blade.php)
    ----------------------------------------------------
    Digunakan bersama oleh Admin maupun User (Pelanggan).
--}}
@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="row justify-content-center py-2 py-md-4">
    <div class="col-md-7 col-lg-5">
        <div class="mb-4 text-center">
            <div class="eyebrow mb-1">Akses Akun</div>
            <h1 class="h2 fw-semibold mb-1">Masuk ke Rasa Nusantara</h1>
            <p class="small text-muted-warm mb-0">Kelola reservasi meja Anda atau masuk ke panel pengelola.</p>
        </div>

        <div class="panel panel-accent-top p-4 p-md-4">
            <form action="{{ route('login.attempt') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Alamat Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="nama@email.com"
                           autofocus
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan kata sandi"
                           required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small text-muted-warm" for="remember">Ingat saya</label>
                    </div>
                    <a href="{{ route('register') }}" class="small fw-semibold text-decoration-none" style="color: var(--brand);">
                        Buat akun baru
                    </a>
                </div>

                <button type="submit" class="btn btn-brand w-100 py-2">
                    Masuk
                </button>
            </form>
        </div>

        {{-- Catatan akun demo untuk pengujian --}}
        <div class="panel-linen p-3 mt-3 small">
            <div class="fw-semibold mb-2" style="color: var(--ink-main);">Akun pengujian</div>
            <div class="d-flex flex-column gap-1 text-muted-warm">
                <div><strong style="color: var(--ink-main);">Admin:</strong> <code>admin@rasanusantara.id</code> / <code>admin123</code></div>
                <div><strong style="color: var(--ink-main);">Pelanggan:</strong> <code>user@rasanusantara.id</code> / <code>user123</code></div>
            </div>
        </div>
    </div>
</div>
@endsection
