<header class="unp-admin-header">
    <a class="unpam-brand" href="{{ route('admin.dashboard') }}" aria-label="UNPAM - Prodi SI">
        <span class="unpam-brand__name">UNPAM - Prodi SI</span>
    </a>

    <nav class="unp-admin-nav" aria-label="Admin navigation">
        <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            Dashboard
        </a>
        <span class="unp-admin-nav__user">{{ auth()->user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </nav>
</header>
