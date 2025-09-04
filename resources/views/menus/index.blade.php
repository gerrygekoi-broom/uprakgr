@extends('layouts.app')

@section('title', 'Daftar Menu')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center bg-light p-4 rounded shadow-sm">
                <div>
                    <h1 class="h2 mb-0 text-primary">
                        <i class="fas fa-utensils me-2"></i>Daftar Menu
                    </h1>
                    <p class="text-muted mb-0">Kelola menu restoran Anda</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-info">
                        <i class="fas fa-list me-1"></i>Lihat Pesanan
                    </a>
                    <a href="{{ route('menus.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Tambah Menu Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Cards -->
    <div class="row g-4">
        @foreach($menus as $menu)
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm border-0 hover-card">
                <div class="card-header bg-gradient-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-utensil-spoon me-2"></i>{{ $menu->name }}
                        </h5>
                        <span class="badge bg-{{ $menu->category == 'makanan' ? 'success' : 'info' }}">
                            {{ ucfirst($menu->category) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <p class="card-text text-muted mb-3">{{ $menu->description ?: 'Tidak ada deskripsi' }}</p>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="h4 text-success fw-bold mb-0">
                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                        </span>
                        <small class="text-muted">per porsi</small>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <div class="d-flex gap-2">
                        <a href="{{ route('orders.create') }}?menu_id={{ $menu->id }}" class="btn btn-success btn-sm flex-fill">
                            <i class="fas fa-shopping-cart me-1"></i>Pesan
                        </a>
                        <a href="{{ route('menus.edit', $menu) }}" class="btn btn-outline-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('menus.destroy', $menu) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Empty State -->
    @if($menus->isEmpty())
    <div class="row">
        <div class="col-12">
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-utensils fa-4x text-muted"></i>
                </div>
                <h3 class="text-muted mb-3">Belum ada menu tersedia</h3>
                <p class="text-muted mb-4">Mulai tambahkan menu pertama untuk restoran Anda</p>
                <a href="{{ route('menus.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>Tambah Menu Pertama
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.hover-card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
}

.card-header {
    border-bottom: none;
}

.btn-outline-warning:hover {
    background-color: #ffc107;
    border-color: #ffc107;
}

.btn-outline-danger:hover {
    background-color: #dc3545;
    border-color: #dc3545;
}
</style>
@endsection
