@extends('layouts.app')

@section('content')
<h3 class="mb-4 text-center fw-bold text-dark">Daftar Menu Restoran</h3>

<div class="table-responsive card card-custom p-3">
    <table class="table table-hover align-middle text-center mb-0">
        <thead class="table-warning">
            <tr>
                <th>No</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($menus as $index => $menu)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $menu['nama'] }}</td>
                    <td><span class="badge bg-{{ $menu['kategori'] == 'Makanan' ? 'danger' : 'info' }}">{{ $menu['kategori'] }}</span></td>
                    <td>{{ $menu['harga'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
