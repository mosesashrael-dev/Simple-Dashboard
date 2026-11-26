@extends('layouts.app')

@section('title', 'Daftar Akun - StudentHub')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="bento-card p-4 p-md-5">
            <div class="mb-4">
                <span class="badge-indigo mb-2 d-inline-block">Registrasi Mahasiswa</span>
                <h2 class="fw-bold mb-1">Buat Akun Baru</h2>
                <p class="text-secondary small">Lengkapi data identitas akademik Anda di bawah ini.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <!-- Upload Foto + Live Preview -->
                    <div class="col-12 mb-2">
                        <div class="d-flex align-items-center gap-3 p-3 rounded-4 border bg-light">
                            <img id="preview-photo" src="https://ui-avatars.com/api/?name=User&background=e0e7ff&color=4f46e5&size=80" alt="Preview" class="rounded-circle object-fit-cover border" style="width: 64px; height: 64px;">
                            <div class="flex-grow-1">
                                <label for="photo" class="form-label fw-semibold mb-1 small">Foto Profil (Opsional)</label>
                                <input type="file" class="form-control form-control-sm @error('photo') is-invalid @enderror" id="photo" name="photo" accept="image/png, image/jpeg, image/jpg" onchange="previewImage(event)">
                                @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="nim" class="form-label small fw-semibold text-secondary">NIM</label>
                        <input type="text" class="form-control form-control-bento @error('nim') is-invalid @enderror" id="nim" name="nim" value="{{ old('nim') }}" placeholder="20246051" required autofocus>
                        @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="username" class="form-label small fw-semibold text-secondary">Username</label>
                        <input type="text" class="form-control form-control-bento @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" placeholder="username_unik" required>
                        @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="name" class="form-label small fw-semibold text-secondary">Nama Lengkap</label>
                        <input type="text" class="form-control form-control-bento @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Nama sesuai kartu mahasiswa" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tempat_lahir" class="form-label small fw-semibold text-secondary">Tempat Lahir</label>
                        <input type="text" class="form-control form-control-bento @error('tempat_lahir') is-invalid @enderror" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="Kota kelahiran" required>
                        @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal_lahir" class="form-label small fw-semibold text-secondary">Tanggal Lahir</label>
                        <input type="date" class="form-control form-control-bento @error('tanggal_lahir') is-invalid @enderror" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                        @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="email" class="form-label small fw-semibold text-secondary">Email</label>
                        <input type="email" class="form-control form-control-bento @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
                        <input type="password" class="form-control form-control-bento @error('password') is-invalid @enderror" id="password" name="password" placeholder="Minimal 8 karakter" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label small fw-semibold text-secondary">Konfirmasi Password</label>
                        <input type="password" class="form-control form-control-bento" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-indigo py-2.5">Selesaikan Pendaftaran</button>
                </div>

                <p class="text-center text-secondary small mt-4 mb-0">
                    Sudah terdaftar? <a href="{{ route('login') }}" class="text-decoration-none fw-semibold" style="color: var(--indigo-primary);">Masuk sekarang</a>
                </p>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            document.getElementById('preview-photo').src = reader.result;
        };
        if(event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endsection