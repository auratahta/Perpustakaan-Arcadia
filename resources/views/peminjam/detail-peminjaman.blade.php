@extends('layouts.app')

@section('title', 'Detail Peminjaman - Perpustakaan Arcadia')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <!-- Tombol Kembali -->
        <div class="mb-3">
            <a href="{{ route('peminjam.dashboard') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <!-- Detail Peminjaman Card -->
        <div class="card">
            <div class="card-header">
                <i class="bi bi-file-text"></i> DETAIL PEMINJAMAN
            </div>
            <div class="card-body">
                <!-- Info Peminjaman -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%"><strong>Kode Pinjam</strong></td>
                                <td>: {{ $peminjaman->kode_pinjam }}</td>
                            </tr>
                            <tr>
                                <td><strong>Peminjam</strong></td>
                                <td>: {{ $peminjaman->peminjam->nama_peminjam }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Pesan</strong></td>
                                <td>: {{ date('d/m/Y', strtotime($peminjaman->tgl_pesan)) }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Ambil</strong></td>
                                <td>: {{ date('d/m/Y', strtotime($peminjaman->tgl_ambil)) }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%"><strong>Tgl Wajib Kembali</strong></td>
                                <td>: {{ $peminjaman->tgl_wajibkembali ? date('d/m/Y', strtotime($peminjaman->tgl_wajibkembali)) : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tgl Kembali</strong></td>
                                <td>: {{ $peminjaman->tgl_kembali ? date('d/m/Y', strtotime($peminjaman->tgl_kembali)) : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Status</strong></td>
                                <td>: 
                                    @if($peminjaman->status_pinjam == 'diproses')
                                        <span class="badge bg-warning text-dark">DIPROSES</span>
                                    @elseif($peminjaman->status_pinjam == 'disetujui')
                                        <span class="badge bg-success">DISETUJUI</span>
                                    @elseif($peminjaman->status_pinjam == 'ditolak')
                                        <span class="badge bg-danger">DITOLAK</span>
                                    @else
                                        <span class="badge bg-secondary">SELESAI</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Diproses oleh</strong></td>
                                <td>: {{ $peminjaman->admin ? $peminjaman->admin->nama_admin : 'Belum diproses' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>

                <!-- Daftar Buku -->
                <h5 class="mb-3"><i class="bi bi-book"></i> Daftar Buku:</h5>
                
                @if($peminjaman->buku->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul Buku</th>
                                    <th>Pengarang</th>
                                    <th>Penerbit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($peminjaman->buku as $index => $buku)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $buku->judul_buku }}</td>
                                    <td>{{ $buku->nama_pengarang }}</td>
                                    <td>{{ $buku->nama_penerbit }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> 
                        Tidak ada buku dalam peminjaman ini.
                    </div>
                @endif

                <!-- Status Info -->
                @if($peminjaman->status_pinjam == 'diproses')
                    <div class="alert alert-info mt-3">
                        <i class="bi bi-info-circle"></i> 
                        Peminjaman Anda sedang diproses oleh admin. Mohon tunggu konfirmasi.
                    </div>
                @elseif($peminjaman->status_pinjam == 'disetujui')
                    <div class="alert alert-success mt-3">
                        <i class="bi bi-check-circle"></i> 
                        Peminjaman Anda telah disetujui! Silakan ambil buku di jalur drive-thru dengan menunjukkan kode pinjam.
                    </div>
                @elseif($peminjaman->status_pinjam == 'ditolak')
                    <div class="alert alert-danger mt-3">
                        <i class="bi bi-x-circle"></i> 
                        Peminjaman Anda ditolak. Silakan hubungi admin untuk informasi lebih lanjut.
                    </div>
                @else
                    <div class="alert alert-secondary mt-3">
                        <i class="bi bi-check-all"></i> 
                        Peminjaman telah selesai. Terima kasih telah menggunakan layanan kami!
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection