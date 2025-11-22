@extends('layouts.LayoutAdmin')

@section('title', 'Add Product')

@section('content')
    <header class="topbar">
        <h1>Add New Product</h1>
    </header>

    <section class="page">
        @if ($errors->any())
            <div style="background:#ffe8e8;padding:10px 20px;border-radius:8px;margin-bottom:10px;color:#c00;">
                <strong>Validation failed:</strong>
                <ul style="margin:5px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="form-card">
            @csrf

            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category_id" required>
                    <option value="">-- Select Category --</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Price</label>
                <input type="number" name="price" min="0" value="{{ old('price') }}" required>
            </div>

            <div class="form-group">
                <label>Stock</label>
                <input type="number" name="stock" min="0" value="{{ old('stock') }}" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="4">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label>Image</label>
                <input type="file" name="image" accept="image/*">
            </div>

            <div class="form-group">
                <label><input type="checkbox" name="is_active" checked> Active</label>
            </div>

            <button type="submit" class="btn-primary">Save</button>
        </form>
    </section>
@endsection
