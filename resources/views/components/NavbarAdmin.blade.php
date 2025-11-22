<header class="topbar">
    <div>
        <h1>Good morning, {{ auth()->user()->name ?? 'Admin' }} 👋</h1>
        <p class="subtitle">Overview of your store today</p>
    </div>
    <div class="profile" id="profile-initial">{{ strtoupper(substr(auth()->user()->email ?? 'A', 0, 1)) }}</div>
</header>
