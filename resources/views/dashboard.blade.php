@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">Selamat Datang, {{ $username ?? 'Pengunjung' }} 👋</h2>
        <p class="text-muted fs-5">Kelola dan pantau menu restoran Anda dengan mudah di <strong>Restoku</strong>.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <!-- Card Statistik -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center">
                    <i class="bi bi-clipboard-data fs-1 text-warning mb-2"></i>
                    <h5 class="fw-semibold">Total Menu</h5>
                    <p class="text-muted mb-0 fs-5">5 Item</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center">
                    <i class="bi bi-cup-straw fs-1 text-warning mb-2"></i>
                    <h5 class="fw-semibold">Kategori</h5>
                    <p class="text-muted mb-0 fs-5">Makanan & Minuman</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center">
                    <i class="bi bi-check-circle fs-1 text-warning mb-2"></i>
                    <h5 class="fw-semibold">Status Restoran</h5>
                    <p class="text-success mb-0 fs-5">Aktif</p>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('pengelolaan', ['username' => $username]) }}" class="btn btn-warning px-4 fw-semibold text-white shadow-sm">
            Lihat Daftar Menu 🍛
        </a>
    </div>
</div>
@endsection