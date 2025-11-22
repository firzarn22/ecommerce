@extends('layouts.LayoutAdmin')
@section('title', 'Categories • ' . config('app.name'))

@section('content')
    <header class="topbar">
        <h1>Manage Categories</h1>
        <a class="btn-primary" href="{{ route('admin.categories.create') }}">+ Add Category</a>
    </header>

    <section class="page">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th>Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $i => $c)
                    <tr>
                        <td>{{ $i + $categories->firstItem() }}</td>
                        <td>
                            @if ($c->image_path)
                                <img src="{{ asset('storage/' . $c->image_path) }}" alt="{{ $c->name }}" width="60"
                                    height="60" style="border-radius:8px;object-fit:cover;">
                            @else
                                <div class="img-placeholder small">No</div>
                            @endif
                        </td>
                        <td>{{ $c->name }}</td>
                        <td class="muted small">{{ $c->slug }}</td>
                        <td>
                            <span class="badge {{ $c->is_active ? 'badge-success' : 'badge-danger' }}">
                                {{ $c->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>{{ $c->updated_at->format('d M Y H:i') }}</td>
                        <td>
                            <div class="action-buttons">

                                <a href="{{ route('admin.categories.edit', $c->id) }}" class="btn-edit small">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $c->id) }}" method="POST"
                                    class="d-inline" onsubmit="return confirm('Delete this category?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-delete small">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No categories.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $categories->links() }}
        </div>
    </section>
@endsection
