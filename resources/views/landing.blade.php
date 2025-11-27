@extends('layouts.app')

@section('title', 'Perpustakaan Arcadia - Drive Thru System')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <!-- Hero Section -->
        <div class="card border-primary mb-4">
            <div class="card-body text-center py-5">
                <i class="bi bi-book display-1 text-primary mb-3"></i>
                <h1 class="display-4 fw-bold mb-3">Perpustakaan Arcadia</h1>
                <h3 class="text-muted mb-4">Drive Thru System</h3>
                <p class="lead mb-4">
                    Sistem peminjaman buku secara online dengan layanan drive-thru. 
                    Pesan buku secara online, ambil melalui jalur drive-thru!
                </p>
                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5">
                        <i class="bi bi-box-arrow-in-right"></i> Login Peminjam
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg px-5">
                        <i class="bi bi-person-plus"></i> Daftar Akun Baru
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection