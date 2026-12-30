{{--
    Halaman Registrasi Pelanggan (resources/views/auth/register.blade.php)
    ----------------------------------------------------------------------
    Role otomatis diatur menjadi 'user' di sisi server (AuthController@register).
--}}
@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="row justify-content-center py-2 py-md-4">
    <div class="col-md-8 col-lg-6">
        <div class="mb-4 text-center">
            <div class="eyebrow mb-1">Pendaftaran Pelanggan</div>
            <h1 class="h2 fw-semibold mb-1">Buat Akun Baru</h1>
            <p class="small text-muted-warm mb-0">Daftar untuk menyimpan riwayat reservasi dan mengunduh tiket PDF kapan saja.</p>
        </div>

        <div class="panel panel-spice-top p-4">
            <form action="{{ route('register.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text"
                           id="name"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama lengkap Anda"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="contoh@email.com"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="no_hp" class="form-label fw-semibold">No. HP / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text"
                               id="no_hp"
                               name="no_hp"
                               class="form-control @error('no_hp') is-invalid @enderror"
                               value="{{ old('no_hp') }}"
                               placeholder="08xxxxxxxxxx"
                               required>
                        @error('no_hp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold">Kata Sandi <span class="text-danger">*</span></label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimal 6 karakter"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Sandi <span class="text-danger">*</span></label>
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Ulangi kata sandi"
                               required>
                    </div>
                </div>

                <button type="submit" class="btn btn-brand w-100 py-2">
                    Daftar Sekarang
                </button>

                <div class="text-center mt-3 small text-muted-warm">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: var(--brand);">Masuk di sini</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
