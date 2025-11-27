@extends('layouts.app')

@section('title', 'Form Pemesanan Peminjaman - Perpustakaan Arcadia')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-calendar-plus"></i> Form Peminjaman Buku
            </div>
            <div class="card-body">
                <form action="{{ route('peminjam.peminjaman.store') }}" method="POST" id="formPeminjaman">
                    @csrf
                    
                    <!-- Tanggal Ambil -->
                    <div class="mb-4">
                        <label for="tgl_ambil" class="form-label">Tanggal Ambil <span class="text-danger">*</span></label>
                        <input type="date" 
                               class="form-control @error('tgl_ambil') is-invalid @enderror" 
                               id="tgl_ambil" 
                               name="tgl_ambil" 
                               value="{{ old('tgl_ambil', date('Y-m-d')) }}" 
                               min="{{ date('Y-m-d') }}"
                               required>
                        @error('tgl_ambil')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Pilih tanggal Anda ingin mengambil buku</div>
                    </div>

                    <!-- Tambahkan Buku -->
                    <div class="mb-4">
                        <label class="form-label">Tambahkan Buku <span class="text-danger">*</span></label>
                        <div class="input-group mb-2">
                            <select class="form-select" id="selectBuku">
                                <option value="">-- Pilih Buku --</option>
                                @foreach($bukuList as $buku)
                                    <option value="{{ $buku->id_buku }}" 
                                            data-judul="{{ $buku->judul_buku }}"
                                            data-pengarang="{{ $buku->nama_pengarang }}">
                                        {{ $buku->judul_buku }} - {{ $buku->nama_pengarang }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-primary" id="btnTambahBuku">
                                <i class="bi bi-plus"></i> Add
                            </button>
                        </div>
                        @error('buku_ids')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Daftar Buku Dipinjam -->
                    <div class="mb-4">
                        <label class="form-label">Daftar Buku Dipinjam:</label>
                        <div id="daftarBuku" class="border rounded p-3 bg-light">
                            <p class="text-muted mb-0" id="emptyMessage">Belum ada buku yang ditambahkan</p>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success btn-action" id="btnSimpan" disabled>
                            <i class="bi bi-check-circle"></i> SIMPAN PEMESANAN
                        </button>
                        <a href="{{ route('peminjam.dashboard') }}" class="btn btn-secondary btn-action">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Script untuk mengelola daftar buku yang dipinjam
document.addEventListener('DOMContentLoaded', function() {
    const selectBuku = document.getElementById('selectBuku');
    const btnTambahBuku = document.getElementById('btnTambahBuku');
    const daftarBuku = document.getElementById('daftarBuku');
    const emptyMessage = document.getElementById('emptyMessage');
    const btnSimpan = document.getElementById('btnSimpan');
    
    let bukuDipinjam = [];

    // Function untuk render daftar buku
    function renderDaftarBuku() {
        if (bukuDipinjam.length === 0) {
            emptyMessage.style.display = 'block';
            btnSimpan.disabled = true;
            return;
        }
        
        emptyMessage.style.display = 'none';
        btnSimpan.disabled = false;
        
        let html = '<ul class="list-group">';
        bukuDipinjam.forEach((buku, index) => {
            html += `
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>${buku.judul}</strong><br>
                        <small class="text-muted">Pengarang: ${buku.pengarang}</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-danger" onclick="hapusBuku(${index})">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                    <input type="hidden" name="buku_ids[]" value="${buku.id}">
                </li>
            `;
        });
        html += '</ul>';
        
        daftarBuku.innerHTML = html;
    }

    // Function untuk tambah buku
    btnTambahBuku.addEventListener('click', function() {
        const selectedOption = selectBuku.options[selectBuku.selectedIndex];
        const bukuId = selectedOption.value;
        
        if (!bukuId) {
            alert('Pilih buku terlebih dahulu!');
            return;
        }
        
        // Cek duplikat
        if (bukuDipinjam.some(b => b.id == bukuId)) {
            alert('Buku sudah ditambahkan!');
            return;
        }
        
        // Tambahkan ke array
        bukuDipinjam.push({
            id: bukuId,
            judul: selectedOption.dataset.judul,
            pengarang: selectedOption.dataset.pengarang
        });
        
        renderDaftarBuku();
        selectBuku.value = '';
    });

    // Function untuk hapus buku (global function)
    window.hapusBuku = function(index) {
        bukuDipinjam.splice(index, 1);
        renderDaftarBuku();
    };
    
    // Initial render
    renderDaftarBuku();
});
</script>
@endpush