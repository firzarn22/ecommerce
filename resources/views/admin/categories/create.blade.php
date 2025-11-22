@extends('layouts.LayoutAdmin')
@section('title', 'Add Category')

@section('content')
    <header class="topbar">
        <h1>Add New Category</h1>
    </header>

    {{-- <x-flash /> --}}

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
        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="form-card">
            @csrf

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Slug <span class="muted">(optional, auto if empty)</span></label>
                <input type="text" name="slug" value="{{ old('slug') }}">
                @error('slug')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label>Image</label>
                <input type="file" name="image" accept="image/*">
                @error('image')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <label class="form-group" style="display:flex;gap:8px;align-items:center">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                Active
            </label>

            <button type="submit" class="btn-primary">Save</button>
        </form>
    </section>
@endsection
