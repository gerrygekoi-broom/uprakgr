@extends('layouts.app')

@section('title', 'Struk Pesanan #' . $order->id)

@section('content')
<div class="container mt-4">
    <h1>Struk Pesanan #{{ $order->id }}</h1>
    <p><strong>Pelanggan:</strong> {{ $order->customer_name }}</p>
    <p><strong>Nomor Meja:</strong> {{ $order->table_number }}</p>
    <p><strong>Tanggal:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>

    <h3>Detail Pesanan</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Menu</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderItems as $item)
            <tr>
                <td>{{ $item->menu->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2">Total Harga</th>
                <th>Rp {{ number_format($order->total_price, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Kembali ke Daftar Pesanan</a>
</div>
@endsection
