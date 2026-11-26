@extends('layouts.app')

@section('title', 'Dashboard - StudentHub')

@section('content')
<div class="row g-4">
    <!-- Kotak Bento 1: Profil & Foto -->
    <div class="col-lg-4">
        <div class="bento-card p-4 text-center h-100 d-flex flex-column justify-content-center align-items-center">
            <div class="position-relative mb-3">
                @if(Auth::user()->photo)
                    <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Foto Profil" class="rounded-circle object-fit-cover shadow-sm" style="width: 140px; height: 140px; border: 4px solid var(--indigo-soft);">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=4f46e5&color=fff&size=140" alt="Avatar" class="rounded-circle shadow-sm" style="width: 140px; height: 140px; border: 4px solid var(--indigo-soft);">
                @endif
                <span class="position-absolute bottom-0 end-0 bg-success border border-2 border-white rounded-circle p-2" title="Online"></span>
            </div>

            <h4 class="fw-bold mb-1">{{ Auth::user()->name }}</h4>
            <p class="text-secondary small mb-3">@ {{ Auth::user()->username }}</p>
            
            <span class="badge-indigo mb-4">
                NIM: {{ Auth::user()->nim }}
            </span>

            <div class="w-100 pt-3 border-top">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-slate w-100 btn-sm text-danger">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar dari Akun
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Bento Grid Biodata -->
    <div class="col-lg-8">
        <div class="row g-4">
            <!-- Kotak Bento 2: Banner Sapaan -->
            <div class="col-12">
                <div class="bento-card p-4" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: white;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-white bg-opacity-25 rounded-pill mb-2">Dashboard Mahasiswa</span>
                            <h3 class="fw-bold mb-1">Halo, {{ Auth::user()->name }}!</h3>
                            <p class="small text-white text-opacity-75 mb-0">
                                Anda masuk sebagai <strong>{{ Auth::user()->username }}</strong>. Seluruh data identitas Anda tersimpan dengan aman.
                            </p>
                        </div>
                        <i class="bi bi-person-vcard d-none d-sm-block opacity-25" style="font-size: 4.5rem;"></i>
                    </div>
                </div>
            </div>

            <!-- Kotak Bento 3: NIM -->
            <div class="col-md-6">
                <div class="bento-card bento-card-hover p-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="p-2 rounded-3" style="background: var(--indigo-soft); color: var(--indigo-primary);">
                            <i class="bi bi-hash fs-5"></i>
                        </span>
                        <span class="text-secondary small fw-semibold text-uppercase">Nomor Induk Mahasiswa</span>
                    </div>
                    <h4 class="fw-bold mb-0 mt-2">{{ Auth::user()->nim }}</h4>
                </div>
            </div>

            <!-- Kotak Bento 4: Username -->
            <div class="col-md-6">
                <div class="bento-card bento-card-hover p-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="p-2 rounded-3" style="background: #ecfdf5; color: #059669;">
                            <i class="bi bi-at fs-5"></i>
                        </span>
                        <span class="text-secondary small fw-semibold text-uppercase">Username Login</span>
                    </div>
                    <h4 class="fw-bold mb-0 mt-2">{{ Auth::user()->username }}</h4>
                </div>
            </div>

            <!-- Kotak Bento 5: Tempat, Tanggal Lahir -->
            <div class="col-md-6">
                <div class="bento-card bento-card-hover p-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="p-2 rounded-3" style="background: #fffbeb; color: #d97706;">
                            <i class="bi bi-calendar-event fs-5"></i>
                        </span>
                        <span class="text-secondary small fw-semibold text-uppercase">Tempat, Tanggal Lahir</span>
                    </div>
                    <h5 class="fw-bold mb-0 mt-2">
                        {{ Auth::user()->tempat_lahir }}, {{ \Carbon\Carbon::parse(Auth::user()->tanggal_lahir)->translatedFormat('d F Y') }}
                    </h5>
                </div>
            </div>

            <!-- Kotak Bento 6: Email -->
            <div class="col-md-6">
                <div class="bento-card bento-card-hover p-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="p-2 rounded-3" style="background: #f0f9ff; color: #0284c7;">
                            <i class="bi bi-envelope fs-5"></i>
                        </span>
                        <span class="text-secondary small fw-semibold text-uppercase">Alamat Email</span>
                    </div>
                    <h5 class="fw-bold mb-0 mt-2 text-truncate">{{ Auth::user()->email }}</h5>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection