@extends('layouts.app')

@section('title', 'Manajemen Buku - Perpustakaan Arcadia')

@section('content')
<div class="row">
    <div class="col-md-12">
        <!-- Header -->
        <div class="card mb-4 border-primary">
            <div class="card-body">
                <h4 class="mb-0">
                    <i class="bi bi-book"></i> Manajemen Buku
                </h4>
                <p class="text-muted mb-0">Kelola data buku yang tersedia di perpustakaan</p>
            </div>
        </div>

        <!-- Button Tambah Buku -->
        <div class="mb-3">
            <a href="{{ route('admin.buku.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Tambah Buku Baru
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <!-- Daftar Buku -->
        <div class="card">
            <div class="card-header">
                <i class="bi bi-list-ul"></i> Daftar Buku
            </div>
            <div class="card-body">
                @if($buku->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul Buku</th>
                                    <th>Pengarang</th>
                                    <th>Penerbit</th>
                                    <th>Tgl Terbit</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($buku as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $item->judul_buku }}</strong></td>
                                    <td>{{ $item->nama_pengarang }}</td>
                                    <td>{{ $item->nama_penerbit }}</td>
                                    <td>{{ date('d/m/Y', strtotime($item->tgl_terbit)) }}</td>
                                    <td>
                                        <a href="{{ route('admin.buku.edit', $item->id_buku) }}" 
                                           class="btn btn-sm btn-warning mb-1">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        
                                        <form action="{{ route('admin.buku.destroy', $item->id_buku) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger mb-1">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle"></i> 
                        Belum ada buku yang tersedia. Klik tombol "Tambah Buku Baru" untuk memulai.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection