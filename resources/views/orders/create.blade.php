@extends('layouts.app')

@section('title', 'Buat Pesanan')

@section('content')
<h1>Buat Pesanan Baru</h1>

<form action="{{ route('orders.store') }}" method="POST" id="orderForm">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="customer_name" class="form-label">Nama Pelanggan</label>
                <input type="text" class="form-control @error('customer_name') is-invalid @enderror" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required>
                @error('customer_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="table_number" class="form-label">Nomor Meja</label>
                <input type="number" class="form-control @error('table_number') is-invalid @enderror" id="table_number" name="table_number" value="{{ old('table_number') }}" required min="1" step="1">
                @error('table_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <h3>Item Menu</h3>
    <div id="menuItems">
        <div class="menu-item row mb-3">
            <div class="col-md-6">
                <label class="form-label">Menu</label>
                <select class="form-select menu-select" name="menu_ids[]" required>
                    <option value="">Pilih Menu</option>
                    @foreach($menus as $menu)
                    <option value="{{ $menu->id }}" data-price="{{ $menu->price }}" {{ request('menu_id') == $menu->id ? 'selected' : '' }}>{{ $menu->name }} - Rp {{ number_format($menu->price, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jumlah</label>
                <input type="number" class="form-control quantity-input" name="quantities[]" value="1" required min="1">
            </div>
            <div class="col-md-2">
                <label class="form-label">Subtotal</label>
                <input type="text" class="form-control subtotal-display" readonly value="Rp 0">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-danger remove-item">Hapus</button>
            </div>
        </div>
    </div>

    <button type="button" class="btn btn-secondary mb-3" id="addItem">Tambah Item Menu</button>

    <div class="mb-3">
        <h4>Total: <span id="totalPrice">Rp 0</span></h4>
    </div>

    <button type="submit" class="btn btn-primary">Buat Pesanan</button>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Batal</a>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemCount = 1;

    // Add new menu item
    document.getElementById('addItem').addEventListener('click', function() {
        const menuItems = document.getElementById('menuItems');
        const firstItem = menuItems.querySelector('.menu-item');
        const newItem = firstItem.cloneNode(true);

        // Reset values
        newItem.querySelector('.menu-select').value = '';
        newItem.querySelector('.quantity-input').value = 1;
        newItem.querySelector('.subtotal-display').value = 'Rp 0';

        menuItems.appendChild(newItem);
        itemCount++;
        updateTotal();
    });

    // Remove menu item
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            if (itemCount > 1) {
                e.target.closest('.menu-item').remove();
                itemCount--;
                updateTotal();
            }
        }
    });

    // Update subtotal when menu or quantity changes
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('menu-select') || e.target.classList.contains('quantity-input')) {
            updateSubtotal(e.target.closest('.menu-item'));
            updateTotal();
        }
    });

    function updateSubtotal(item) {
        const select = item.querySelector('.menu-select');
        const quantity = item.querySelector('.quantity-input');
        const subtotal = item.querySelector('.subtotal-display');

        const selectedOption = select.options[select.selectedIndex];
        const price = selectedOption ? parseFloat(selectedOption.getAttribute('data-price')) || 0 : 0;
        const qty = parseInt(quantity.value) || 0;
        const total = price * qty;

        subtotal.value = 'Rp ' + total.toLocaleString('id-ID');
    }

    function updateTotal() {
        const subtotals = document.querySelectorAll('.subtotal-display');
        let total = 0;

        subtotals.forEach(function(subtotal) {
            const value = subtotal.value.replace('Rp ', '').replace(/\./g, '');
            total += parseInt(value) || 0;
        });

        document.getElementById('totalPrice').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    // Initialize first item
    updateTotal();

    // Handle pre-selected menu
    const preSelectedMenu = document.querySelector('.menu-select option[selected]');
    if (preSelectedMenu) {
        const firstItem = document.querySelector('.menu-item');
        updateSubtotal(firstItem);
        updateTotal();
    }
});
</script>
@endsection
