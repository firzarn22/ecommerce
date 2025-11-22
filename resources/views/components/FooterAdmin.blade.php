<form id="logout-form" action="{{ route('account.logout') }}" method="POST">
    @csrf
    <button class="logout-btn" type="submit" id="logout-btn">🚪 Logout</button>
</form>
