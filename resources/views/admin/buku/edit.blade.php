@extends('layouts.app')

@section('title', 'Edit Buku - Perpustakaan Arcadia')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <!-- Header -->
        <div class="mb-3">
            <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- Form Edit Buku -->
        <div class="card">
            <div class="card-header">
                <i class="bi bi-pencil"></i> Form Edit Buku
            </div>
            <div class="card-body">
                <form action="{{ route('admin.buku.update', $buku->id_buku) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Judul Buku -->
                    <div class="mb-3">
                        <label for="judul_buku" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('judul_buku') is-invalid @enderror" 
                               id="judul_buku" 
                               name="judul_buku" 
                               value="{{ old('judul_buku', $buku->judul_buku) }}" 
                               required 
                               autofocus
                               placeholder="Masukkan judul buku">
                        @error('judul_buku')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama Pengarang -->
                    <div class="mb-3">
                        <label for="nama_pengarang" class="form-label">Nama Pengarang <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('nama_pengarang') is-invalid @enderror" 
                               id="nama_pengarang" 
                               name="nama_pengarang" 
                               value="{{ old('nama_pengarang', $buku->nama_pengarang) }}" 
                               required
                               placeholder="Masukkan nama pengarang">
                        @error('nama_pengarang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama Penerbit -->
                    <div class="mb-3">
                        <label for="nama_penerbit" class="form-label">Nama Penerbit <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('nama_penerbit') is-invalid @enderror" 
                               id="nama_penerbit" 
                               name="nama_penerbit" 
                               value="{{ old('nama_penerbit', $buku->nama_penerbit) }}" 
                               required
                               placeholder="Masukkan nama penerbit">
                        @error('nama_penerbit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tanggal Terbit -->
                    <div class="mb-4">
                        <label for="tgl_terbit" class="form-label">Tanggal Terbit <span class="text-danger">*</span></label>
                        <input type="date" 
                               class="form-control @error('tgl_terbit') is-invalid @enderror" 
                               id="tgl_terbit" 
                               name="tgl_terbit" 
                               value="{{ old('tgl_terbit', $buku->tgl_terbit) }}" 
                               required>
                        @error('tgl_terbit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success btn-action">
                            <i class="bi bi-check-circle"></i> Update
                        </button>
                        <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary btn-action">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection