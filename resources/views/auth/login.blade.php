@extends('layouts.app')

@section('title', 'Login - StudentHub')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 65vh;">
    <div class="col-md-6 col-lg-4">
        <div class="bento-card p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-3" style="width: 48px; height: 48px; background: var(--indigo-soft); color: var(--indigo-primary);">
                    <i class="bi bi-lock-fill fs-4"></i>
                </div>
                <h3 class="fw-bold mb-1">Selamat Datang</h3>
                <p class="text-secondary small">Masuk menggunakan username Anda</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success rounded-3 small">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label small fw-semibold text-secondary">Username</label>
                    <input type="text" class="form-control form-control-bento @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
                    <input type="password" class="form-control form-control-bento @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                        <label class="form-check-label small text-secondary" for="remember_me">Ingat sesi saya</label>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-indigo py-2.5">Masuk</button>
                </div>

                <p class="text-center text-secondary small mt-4 mb-0">
                    Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-semibold" style="color: var(--indigo-primary);">Daftar di sini</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection