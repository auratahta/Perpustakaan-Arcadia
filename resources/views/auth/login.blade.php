@extends('layouts.app')

@section('title', 'Login - Perpustakaan Arcadia')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </div>
            <div class="card-body">
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    
                    <!-- Username -->
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" 
                               class="form-control @error('username') is-invalid @enderror" 
                               id="username" 
                               name="username" 
                               value="{{ old('username') }}" 
                               required 
                               autofocus
                               placeholder="Masukkan username">
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               id="password" 
                               name="password" 
                               required
                               placeholder="Masukkan password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Role Selection -->
                    <div class="mb-4">
                        <label class="form-label">Login sebagai:</label>
                        <div class="form-check">
                            <input class="form-check-input @error('role') is-invalid @enderror" 
                                   type="radio" 
                                   name="role" 
                                   id="role_peminjam" 
                                   value="peminjam" 
                                   {{ old('role') == 'peminjam' || !old('role') ? 'checked' : '' }}>
                            <label class="form-check-label" for="role_peminjam">
                                <i class="bi bi-person"></i> Peminjam
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input @error('role') is-invalid @enderror" 
                                   type="radio" 
                                   name="role" 
                                   id="role_admin" 
                                   value="admin"
                                   {{ old('role') == 'admin' ? 'checked' : '' }}>
                            <label class="form-check-label" for="role_admin">
                                <i class="bi bi-person-badge"></i> Admin
                            </label>
                        </div>
                        @error('role')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-box-arrow-in-right"></i> LOGIN
                        </button>
                    </div>

                    <!-- Link to Register -->
                    <div class="text-center mt-3">
                        <p class="mb-0">Belum punya akun? 
                            <a href="{{ route('register') }}" class="text-decoration-none">
                                Daftar Akun Baru
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection