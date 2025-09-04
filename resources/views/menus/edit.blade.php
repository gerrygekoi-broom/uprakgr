@extends('layouts.app')

@section('title', 'Edit Menu')

@section('content')
<h1>Edit Menu</h1>

<form action="{{ route('menus.update', $menu) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Nama Menu</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $menu->name) }}" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="category" class="form-label">Kategori</label>
        <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
            <option value="">Pilih Kategori</option>
            <option value="makanan" {{ old('category', $menu->category) == 'makanan' ? 'selected' : '' }}>Makanan</option>
            <option value="minuman" {{ old('category', $menu->category) == 'minuman' ? 'selected' : '' }}>Minuman</option>
        </select>
        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="price" class="form-label">Harga (Rp)</label>
        <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $menu->price) }}" required min="0" step="100">
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Deskripsi (opsional)</label>
        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description">{{ old('description', $menu->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Perbarui Menu</button>
    <a href="{{ route('menus.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
