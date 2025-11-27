@extends('layouts.app')

@section('title', 'Formulir Pendaftaran - Perpustakaan Arcadia')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-person-plus"></i> Formulir Pendaftaran Peminjam
            </div>
            <div class="card-body">
                <form action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Nama Lengkap -->
                    <div class="mb-3">
                        <label for="nama_peminjam" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('nama_peminjam') is-invalid @enderror" 
                               id="nama_peminjam" 
                               name="nama_peminjam" 
                               value="{{ old('nama_peminjam') }}" 
                               required 
                               autofocus
                               placeholder="Masukkan nama lengkap">
                        @error('nama_peminjam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Username -->
                    <div class="mb-3">
                        <label for="user_peminjam" class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('user_peminjam') is-invalid @enderror" 
                               id="user_peminjam" 
                               name="user_peminjam" 
                               value="{{ old('user_peminjam') }}" 
                               required
                               placeholder="Masukkan username untuk login">
                        @error('user_peminjam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Username akan digunakan untuk login</div>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="pass_peminjam" class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" 
                               class="form-control @error('pass_peminjam') is-invalid @enderror" 
                               id="pass_peminjam" 
                               name="pass_peminjam" 
                               required
                               placeholder="Masukkan password (minimal 6 karakter)">
                        @error('pass_peminjam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Minimal 6 karakter</div>
                    </div>

                    <!-- Upload Foto -->
                    <div class="mb-4">
                        <label for="foto_peminjam" class="form-label">Upload Foto</label>
                        <input type="file" 
                               class="form-control @error('foto_peminjam') is-invalid @enderror" 
                               id="foto_peminjam" 
                               name="foto_peminjam"
                               accept="image/jpeg,image/png,image/jpg">
                        @error('foto_peminjam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Format: JPG, JPEG, PNG. Maksimal 2MB</div>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> DAFTAR
                        </button>
                    </div>

                    <!-- Link to Login -->
                    <div class="text-center mt-3">
                        <p class="mb-0">Sudah punya akun? 
                            <a href="{{ route('login') }}" class="text-decoration-none">
                                Login disini
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection