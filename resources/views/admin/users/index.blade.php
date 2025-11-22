@extends('layouts.LayoutAdmin')
@section('title', 'Users • ' . config('app.name'))

@section('content')
    <header class="topbar" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
        <div>
            <h1>Manage Users</h1>
        </div>
    </header>

    <section class="page">

        <div class="panel">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name & Email</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $i => $u)
                        <tr>
                            <td>{{ $i + $users->firstItem() }}</td>
                            <td>
                                <div style="font-weight:600">{{ $u->name }}</div>
                                <div class="muted small">{{ $u->email }}</div>
                            </td>
                            <td>
                                <span class="badge {{ $u->role === 'admin' ? 'badge-primary' : 'badge-info' }}">
                                    {{ ucfirst($u->role) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination">
                {{ $users->links() }}
            </div>
        </div>
    </section>
@endsection
