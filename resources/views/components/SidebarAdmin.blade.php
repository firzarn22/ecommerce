<aside class="sidebar">
    <h2 class="logo">{{ config('app.name', 'Lightique') }}</h2>
    <nav class="menu">
        <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>🏠 Dashboard</a>
        <a href="{{ route('admin.categories.index') }}" @class(['active' => request()->routeIs('admin.categories.*')])>📂 Categories</a>
        <a href="{{ route('admin.products.index') }}" @class(['active' => request()->routeIs('admin.products.*')])>📦 Products</a>
        <a href="{{ route('admin.users.index') }}" @class(['active' => request()->routeIs('admin.users.*')])>👤 Users</a>
        <a href="{{ route('admin.orders.index') }}" @class(['active' => request()->routeIs('admin.orders.*')])>🧾 Orders</a>
    </nav>
</aside>
