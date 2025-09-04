@extends('layouts.app')

@section('title', 'Daftar Pesanan')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center bg-light p-4 rounded shadow-sm">
                <div>
                    <h1 class="h2 mb-0 text-primary">
                        <i class="fas fa-receipt me-2"></i>Daftar Pesanan
                    </h1>
                    <p class="text-muted mb-0">Kelola semua pesanan restoran</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('menus.index') }}" class="btn btn-outline-info">
                        <i class="fas fa-utensils me-1"></i>Lihat Menu
                    </a>
                    <a href="{{ route('orders.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Buat Pesanan Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if($orders->isEmpty())
    <!-- Empty State -->
    <div class="row">
        <div class="col-12">
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-receipt fa-4x text-muted"></i>
                </div>
                <h3 class="text-muted mb-3">Belum ada pesanan</h3>
                <p class="text-muted mb-4">Mulai buat pesanan pertama untuk restoran Anda</p>
                <a href="{{ route('orders.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>Buat Pesanan Pertama
                </a>
            </div>
        </div>
    </div>
    @else
    <!-- Orders Grid -->
    <div class="row g-4">
        @foreach($orders as $order)
        <div class="col-xl-4 col-lg-6">
            <div class="card h-100 shadow-sm border-0 hover-card">
                <div class="card-header bg-gradient-success text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-hashtag me-2"></i>Pesanan #{{ $order->id }}
                        </h5>
                        <small class="text-white-50">
                            {{ $order->created_at->format('d/m/Y') }}
                        </small>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Customer Info -->
                    <div class="row mb-3">
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-user text-primary me-2"></i>
                                <span class="fw-bold">{{ $order->customer_name }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-chair text-info me-2"></i>
                                <span>Meja {{ $order->table_number }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-list-ul me-1"></i>Detail Pesanan
                        </h6>
                        <div class="order-items">
                            @foreach($order->orderItems as $item)
                            <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-light text-dark me-2">{{ $item->quantity }}x</span>
                                    <span class="small">{{ $item->menu->name }}</span>
                                </div>
                                <span class="small fw-bold text-success">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="bg-light p-3 rounded">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Total Pembayaran:</span>
                            <span class="h5 text-success fw-bold mb-0">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <div class="d-flex gap-2">
                        <a href="{{ route('orders.edit', $order) }}" class="btn btn-outline-warning btn-sm flex-fill">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                        <a href="{{ route('orders.receipt', $order) }}" class="btn btn-outline-success btn-sm flex-fill" target="_blank">
                            <i class="fas fa-print me-1"></i>Cetak Struk
                        </a>
                        <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Summary Stats -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <h3 class="mb-1">{{ $orders->count() }}</h3>
                            <p class="mb-0">Total Pesanan</p>
                        </div>
                        <div class="col-md-4">
                            <h3 class="mb-1">{{ $orders->sum('total_price') }}</h3>
                            <p class="mb-0">Total Pendapatan</p>
                        </div>
                        <div class="col-md-4">
                            <h3 class="mb-1">{{ $orders->sum(function($order) { return $order->orderItems->sum('quantity'); }) }}</h3>
                            <p class="mb-0">Item Terjual</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
.bg-gradient-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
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

.order-items {
    max-height: 120px;
    overflow-y: auto;
}

.btn-outline-warning:hover {
    background-color: #ffc107;
    border-color: #ffc107;
}

.btn-outline-success:hover {
    background-color: #198754;
    border-color: #198754;
}

.btn-outline-danger:hover {
    background-color: #dc3545;
    border-color: #dc3545;
}
</style>
@endsection
