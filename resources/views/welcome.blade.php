@extends('layouts.app')

@section('title', 'Home - StudentHub')

@section('content')
<div class="row g-4">
    <!-- Kotak Bento Utama (Hero) -->
    <div class="col-lg-8">
        <div class="bento-card p-4 p-md-5 h-100 d-flex flex-column justify-content-between">
            <div>
                <span class="badge-indigo d-inline-block mb-3">
                    <i class="bi bi-stars me-1"></i> Sistem Akademik 
                </span>
                <h1 class="display-5 fw-bold text-dark mb-3" style="letter-spacing: -0.03em;">
                    Kelola identitas mahasiswa 
                </h1>
                <p class="text-secondary fs-5 mb-4" style="max-width: 540px;">
                    Akses informasi NIM, biodata diri, dan profil akademik secara cepat melalui sistem autentikasi yang aman.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-3 pt-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-indigo px-4 py-2.5">
                        Buka Dashboard <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-indigo px-4 py-2.5">
                        Masuk ke Akun <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-slate px-4 py-2.5">
                        Registrasi Baru
                    </a>
                @endauth
            </div>
        </div>
    </div>

</div>
@endsection