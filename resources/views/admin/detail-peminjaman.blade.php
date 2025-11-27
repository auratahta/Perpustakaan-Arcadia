@extends('layouts.app')

@section('title', 'Detail Peminjaman Admin - Perpustakaan Arcadia')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <!-- Tombol Kembali -->
        <div class="mb-3">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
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
                                <td width="40%"><strong>Status</strong></td>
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
                
                @if($peminjaman->detilPeminjaman->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul Buku</th>
                                    <th>Pengarang</th>
                                    <th>Penerbit</th>
                                    @if($peminjaman->status_pinjam == 'diproses')
                                        <th>Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($peminjaman->detilPeminjaman as $index => $detil)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $detil->buku->judul_buku }}</td>
                                    <td>{{ $detil->buku->nama_pengarang }}</td>
                                    <td>{{ $detil->buku->nama_penerbit }}</td>
                                    @if($peminjaman->status_pinjam == 'diproses')
                                        <td>
                                            <form action="{{ route('admin.peminjaman.hapus-buku', $peminjaman->kode_pinjam) }}" 
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus buku ini dari daftar?')">
                                                @csrf
                                                <input type="hidden" name="id_buku" value="{{ $detil->buku->id_buku }}">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    @endif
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

                <hr>

                <!-- Action Buttons -->
                @if($peminjaman->status_pinjam == 'diproses')
                    <div class="d-flex gap-2 mt-4">
                        <form action="{{ route('admin.peminjaman.setujui', $peminjaman->kode_pinjam) }}" 
                              method="POST"
                              onsubmit="return confirm('Setujui peminjaman ini?')">
                            @csrf
                            <button type="submit" class="btn btn-success btn-action">
                                <i class="bi bi-check-circle"></i> SETUJUI
                            </button>
                        </form>

                        <form action="{{ route('admin.peminjaman.tolak', $peminjaman->kode_pinjam) }}" 
                              method="POST"
                              onsubmit="return confirm('Tolak peminjaman ini?')">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-action">
                                <i class="bi bi-x-circle"></i> TOLAK
                            </button>
                        </form>

                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-action">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                @elseif($peminjaman->status_pinjam == 'disetujui')
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle"></i> 
                        Peminjaman telah disetujui. Gunakan tombol "Kembalikan" di dashboard untuk konfirmasi pengembalian.
                    </div>
                @elseif($peminjaman->status_pinjam == 'ditolak')
                    <div class="alert alert-danger">
                        <i class="bi bi-x-circle"></i> 
                        Peminjaman telah ditolak.
                    </div>
                @else
                    <div class="alert alert-secondary">
                        <i class="bi bi-check-all"></i> 
                        Peminjaman telah selesai dan buku sudah dikembalikan.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection