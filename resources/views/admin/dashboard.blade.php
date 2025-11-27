@extends('layouts.app')

@section('title', 'Dashboard Admin - Perpustakaan Arcadia')

@section('content')
<div class="row">
    <div class="col-md-12">
        <!-- Welcome Card -->
        <div class="card mb-4 border-success">
            <div class="card-body">
                <h4 class="mb-0">
                    <i class="bi bi-person-badge"></i> Admin Dashboard - {{ $admin->nama_admin }}
                </h4>
                <p class="text-muted mb-0">Kelola semua peminjaman buku di sistem</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mb-3">
            <a href="{{ route('admin.buku.index') }}" class="btn btn-primary">
                <i class="bi bi-book"></i> Kelola Buku
            </a>
        </div>

        <!-- Daftar Peminjaman -->
        <div class="card">
            <div class="card-header">
                <i class="bi bi-list-ul"></i> DAFTAR PEMINJAMAN (ADMIN)
            </div>
            <div class="card-body">
                @if($peminjaman->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Peminjam</th>
                                    <th>Tgl Pesan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($peminjaman as $item)
                                <tr>
                                    <td><strong>{{ $item->kode_pinjam }}</strong></td>
                                    <td>{{ $item->peminjam->nama_peminjam }}</td>
                                    <td>{{ date('d/m/Y', strtotime($item->tgl_pesan)) }}</td>
                                    <td>
                                        @if($item->status_pinjam == 'diproses')
                                            <span class="badge bg-warning text-dark">DIPROSES</span>
                                        @elseif($item->status_pinjam == 'disetujui')
                                            <span class="badge bg-success">DISETUJUI</span>
                                        @elseif($item->status_pinjam == 'ditolak')
                                            <span class="badge bg-danger">DITOLAK</span>
                                        @else
                                            <span class="badge bg-secondary">SELESAI</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.peminjaman.detail', $item->kode_pinjam) }}" 
                                           class="btn btn-sm btn-primary mb-1">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                        
                                        @if($item->status_pinjam == 'disetujui')
                                            <form action="{{ route('admin.peminjaman.konfirmasi-pengembalian', $item->kode_pinjam) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Konfirmasi bahwa buku telah dikembalikan?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success mb-1">
                                                    <i class="bi bi-check-all"></i> Kembalikan
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle"></i> 
                        Belum ada peminjaman yang masuk.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection