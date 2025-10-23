@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 p-4 text-center">
                <div class="mb-3">
                    <i class="bi bi-person-circle fs-1 text-warning"></i>
                </div>
                <h4 class="fw-bold text-dark">Profil Pengguna</h4>
                <p class="text-muted mb-4">Informasi singkat tentang pengguna yang sedang aktif.</p>

                <div class="d-flex justify-content-between px-4 mb-3">
                    <span class="fw-semibold">Username</span>
                    <span>{{ $username ?? 'Tidak Diketahui' }}</span>
                </div>

                <div class="d-flex justify-content-between px-4 mb-3">
                    <span class="fw-semibold">Peran</span>
                    <span>Administrator Restoku</span>
                </div>

                <div class="d-flex justify-content-between px-4 mb-4">
                    <span class="fw-semibold">Status</span>
                    <span class="text-success fw-semibold">Aktif</span>
                </div>

                <a href="{{ route('dashboard', ['username' => $username]) }}" class="btn btn-outline-warning w-100 fw-semibold">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection