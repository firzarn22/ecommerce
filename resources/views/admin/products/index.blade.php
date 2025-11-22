@extends('layouts.LayoutAdmin')

@section('title', 'Manage Products • ' . config('app.name'))

@section('content')

    <header class="topbar">
        <h1>Manage Products</h1>
        <button class="btn-primary" onclick="window.location.href='{{ route('admin.products.create') }}'">
            + Add Product
        </button>
    </header>

    <section class="page">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $i => $p)
                    <tr>
                        <td>{{ $i + $products->firstItem() }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $p->image_path) }}" alt="{{ $p->name }}" width="60"
                                height="60" style="border-radius:8px;object-fit:cover;">
                        </td>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->category->name ?? '-' }}</td>
                        <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                        <td>{{ $p->stock }}</td>
                        <td>
                            @if ($p->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.products.edit', $p->id) }}" class="btn-edit small">Edit</a>

                                <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST"
                                    style="display:inline;" onsubmit="return confirm('Delete this product?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-delete small">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $products->links() }}
        </div>
    </section>
@endsection
