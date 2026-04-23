@extends('layouts.admin')

@section('title', 'Data Barang')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold">Data Barang</h4>
            <p class="text-muted small">Kelola stok dan harga produk Anda.</p>
        </div>
        <a href="{{ route('barang.create') }}" class="btn btn-primary rounded-pill shadow-sm px-4">
            <i class="bi bi-plus-lg me-1"></i> Tambah Barang
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted fw-bold">NO</th>
                        <th class="py-3 text-muted fw-bold">NAMA BARANG</th>
                        <th class="py-3 text-muted fw-bold">HARGA</th>
                        <th class="py-3 text-muted fw-bold text-center">STOK</th>
                        <th class="pe-4 py-3 text-muted fw-bold text-end">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $index => $barang)
                    <tr>
                        <td class="ps-4">{{ $index + 1 }}</td>
                        <td class="fw-bold">{{ $barang->nama_barang }}</td>
                        <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <span class="badge {{ $barang->stok > 10 ? 'bg-success' : 'bg-warning' }} rounded-pill px-3">
                                {{ $barang->stok }}
                            </span>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-outline-info btn-sm rounded-circle me-1" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted small">
                            Belum ada data barang. Silakan tambah data barang baru.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
