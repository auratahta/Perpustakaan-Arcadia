@extends('layouts.app')

@section('title', 'Dashboard Peminjam - Perpustakaan Arcadia')

@section('content')
<div class="row">
    <div class="col-md-12">
        <!-- Welcome Card -->
        <div class="card mb-4 border-primary">
            <div class="card-body">
                <h4 class="mb-0">
                    <i class="bi bi-person-circle"></i> Selamat Datang, {{ $peminjam->nama_peminjam }}!
                </h4>
                <p class="text-muted mb-0">Berikut adalah daftar pemesanan peminjaman buku Anda</p>
            </div>
        </div>

        <!-- Button Buat Pemesanan Baru -->
        <div class="mb-3">
            <a href="{{ route('peminjam.peminjaman.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> BUAT PEMESANAN BARU
            </a>
        </div>

        <!-- Daftar Pemesanan -->
        <div class="card">
            <div class="card-header">
                <i class="bi bi-list-ul"></i> DAFTAR PEMESANAN SAYA
            </div>
            <div class="card-body">
                @if($peminjaman->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kode Pinjam</th>
                                    <th>Tanggal Pesan</th>
                                    <th>Tanggal Ambil</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($peminjaman as $item)
                                <tr>
                                    <td><strong>{{ $item->kode_pinjam }}</strong></td>
                                    <td>{{ date('d/m/Y', strtotime($item->tgl_pesan)) }}</td>
                                    <td>{{ date('d/m/Y', strtotime($item->tgl_ambil)) }}</td>
                                    <td>
                                        @if($item->status_pinjam == 'diproses')
                                            <span class="badge bg-warning text-dark badge-status">
                                                <i class="bi bi-clock-history"></i> DIPROSES
                                            </span>
                                        @elseif($item->status_pinjam == 'disetujui')
                                            <span class="badge bg-success badge-status">
                                                <i class="bi bi-check-circle"></i> DISETUJUI
                                            </span>
                                        @elseif($item->status_pinjam == 'ditolak')
                                            <span class="badge bg-danger badge-status">
                                                <i class="bi bi-x-circle"></i> DITOLAK
                                            </span>
                                        @else
                                            <span class="badge bg-secondary badge-status">
                                                <i class="bi bi-check-all"></i> SELESAI
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('peminjam.peminjaman.detail', $item->kode_pinjam) }}" 
                                           class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i> Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle"></i> 
                        Anda belum memiliki pemesanan. Klik tombol "Buat Pemesanan Baru" untuk memulai.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection