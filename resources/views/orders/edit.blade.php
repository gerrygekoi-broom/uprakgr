@extends('layouts.app')

@section('title', 'Edit Pesanan')

@section('content')
<h1>Edit Pesanan #{{ $order->id }}</h1>

<form action="{{ route('orders.update', $order) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="customer_name" class="form-label">Nama Pelanggan</label>
                <input type="text" class="form-control @error('customer_name') is-invalid @enderror" id="customer_name" name="customer_name" value="{{ old('customer_name', $order->customer_name) }}" required>
                @error('customer_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="table_number" class="form-label">Nomor Meja</label>
                <input type="number" class="form-control @error('table_number') is-invalid @enderror" id="table_number" name="table_number" value="{{ old('table_number', $order->table_number) }}" required min="1">
                @error('table_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <h4>Item Pesanan</h4>
            <div id="order-items">
                @foreach($order->orderItems as $index => $item)
                <div class="order-item mb-3 p-3 border rounded">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Menu</label>
                            <select class="form-select menu-select @error('menu_ids.' . $index) is-invalid @enderror" name="menu_ids[]" required>
                                <option value="">Pilih Menu</option>
                                @foreach($menus as $menu)
                                    <option value="{{ $menu->id }}" {{ $item->menu_id == $menu->id ? 'selected' : '' }}>
                                        {{ $menu->name }} - Rp {{ number_format($menu->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('menu_ids.' . $index)
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jumlah</label>
                            <input type="number" class="form-control quantity-input @error('quantities.' . $index) is-invalid @enderror" name="quantities[]" value="{{ old('quantities.' . $index, $item->quantity) }}" required min="1">
                            @error('quantities.' . $index)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="button" class="btn btn-danger btn-sm w-100 remove-item" {{ count($order->orderItems) <= 1 ? 'disabled' : '' }}>Hapus</button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <button type="button" class="btn btn-secondary btn-sm" id="add-item">Tambah Item</button>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong>Total: Rp <span id="total-price">{{ number_format($order->total_price, 0, ',', '.') }}</span></strong>
                </div>
                <div>
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Update Pesanan</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const orderItems = document.getElementById('order-items');
    const addItemBtn = document.getElementById('add-item');
    const totalPriceEl = document.getElementById('total-price');
    let itemIndex = {{ count($order->orderItems) }};

    // Function to calculate total price
    function calculateTotal() {
        let total = 0;
        const items = orderItems.querySelectorAll('.order-item');

        items.forEach(item => {
            const menuSelect = item.querySelector('.menu-select');
            const quantityInput = item.querySelector('.quantity-input');

            if (menuSelect.value && quantityInput.value) {
                const selectedOption = menuSelect.options[menuSelect.selectedIndex];
                const priceText = selectedOption.textContent.split(' - Rp ')[1];
                if (priceText) {
                    const price = parseInt(priceText.replace(/[.,]/g, ''));
                    const quantity = parseInt(quantityInput.value) || 0;
                    total += price * quantity;
                }
            }
        });

        totalPriceEl.textContent = total.toLocaleString('id-ID');
    }

    // Add new item
    addItemBtn.addEventListener('click', function() {
        const newItem = document.createElement('div');
        newItem.className = 'order-item mb-3 p-3 border rounded';
        newItem.innerHTML = `
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Menu</label>
                    <select class="form-select menu-select" name="menu_ids[]" required>
                        <option value="">Pilih Menu</option>
                        @foreach($menus as $menu)
                            <option value="{{ $menu->id }}">
                                {{ $menu->name }} - Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jumlah</label>
                    <input type="number" class="form-control quantity-input" name="quantities[]" value="1" required min="1">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="button" class="btn btn-danger btn-sm w-100 remove-item">Hapus</button>
                </div>
            </div>
        `;

        orderItems.appendChild(newItem);
        itemIndex++;
        updateRemoveButtons();
        calculateTotal();
    });

    // Remove item
    orderItems.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            if (orderItems.children.length > 1) {
                e.target.closest('.order-item').remove();
                updateRemoveButtons();
                calculateTotal();
            }
        }
    });

    // Update remove buttons state
    function updateRemoveButtons() {
        const removeButtons = orderItems.querySelectorAll('.remove-item');
        removeButtons.forEach(btn => {
            btn.disabled = orderItems.children.length <= 1;
        });
    }

    // Calculate total on change
    orderItems.addEventListener('change', calculateTotal);
    orderItems.addEventListener('input', calculateTotal);

    // Initial calculation
    calculateTotal();
});
</script>
@endsection
