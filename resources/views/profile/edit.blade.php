@extends('layouts.admin')

@section('title', 'Profil Saya')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold">Pengaturan Profil</h4>
        <p class="text-muted small">Kelola informasi akun Anda di sini.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Update Profile Info -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3 text-primary">Informasi Profil</h6>
                <form method="post" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <button type="submit" class="btn btn-primary px-4 rounded-pill">Simpan Perubahan</button>
                    
                    @if (session('status') === 'profile-updated')
                        <span class="text-success small ms-2 animate-fade">Berhasil disimpan.</span>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <!-- Update Password -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3 text-primary">Ganti Password</h6>
                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Password Saat Ini</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Password Baru</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary px-4 rounded-pill">Ganti Password</button>

                    @if (session('status') === 'password-updated')
                        <span class="text-success small ms-2">Berhasil diganti.</span>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Account -->
    <div class="col-md-12 mt-4">
        <div class="card border-0 shadow-sm rounded-3 bg-danger bg-opacity-10">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold text-danger mb-1">Hapus Akun</h6>
                    <p class="text-muted small mb-0">Sekali akun dihapus, semua data akan hilang secara permanen.</p>
                </div>
                <button type="button" class="btn btn-danger px-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#deleteModal">
                    Hapus Akun
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form method="post" action="{{ route('profile.destroy') }}" class="p-4">
                @csrf
                @method('delete')
                <h5 class="fw-bold text-danger">Anda yakin ingin menghapus akun?</h5>
                <p class="text-muted small">Silakan masukkan password Anda untuk konfirmasi penghapusan permanen.</p>
                
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger px-4 rounded-pill">Hapus Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
