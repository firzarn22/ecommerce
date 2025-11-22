@extends('layouts.LayoutAdmin')
@section('title', 'Edit Category')

@section('content')
    <header class="topbar">
        <h1>Edit Category</h1>
    </header>
    <x-flash />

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
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data"
            class="form-card">
            @csrf @method('PUT')

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required>
                @error('name')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Slug <span class="muted">(optional)</span></label>
                <input type="text" name="slug" value="{{ old('slug', $category->slug) }}">
                @error('slug')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="form-group">
                <label>Current Image</label><br>
                @if ($category->image_path)
                    <img src="{{ asset('storage/' . $category->image_path) }}" width="120"
                        style="border-radius:8px;object-fit:cover;">
                @else
                    <span class="muted">No image</span>
                @endif
            </div>

            <div class="form-group">
                <label>Replace Image</label>
                <input type="file" name="image" accept="image/*">
            </div>


            <label class="form-group" style="display:flex;gap:8px;align-items:center">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                Active
            </label>

            <button type="submit" class="btn-primary">Update</button>
        </form>
    </section>
@endsection
