<nav class="navbar navbar-expand-lg navbar-dark main-nav">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ url('/') }}">UNPAM - Prodi SI</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation"
            aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavigation">
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                <a class="nav-link {{ request()->is('profile') ? 'active' : '' }}" href="{{ url('/profile') }}">Profile</a>
                <a class="nav-link {{ request()->is('project*') ? 'active' : '' }}" href="{{ url('/project') }}">Project</a>
                <a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ url('/about') }}">About</a>
                <a class="nav-link {{ request()->is('admin*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Admin</a>
            </div>
        </div>
    </div>
</nav>

<style>
    .main-nav {
        min-height: 56px;
        background: #0d6efd;
        box-shadow: 0 2px 6px rgba(13, 110, 253, 0.2);
    }

    .main-nav .navbar-brand {
        color: #fff;
        font-size: 1.25rem;
    }

    .main-nav .navbar-brand:hover {
        color: #fff;
    }

    .main-nav .nav-link {
        padding: 0.5rem 0.55rem;
        color: rgba(255, 255, 255, 0.78);
        transition: color 0.2s ease;
    }

    .main-nav .nav-link:hover,
    .main-nav .nav-link.active {
        color: #fff;
    }

    .main-nav .navbar-toggler {
        border-color: rgba(255, 255, 255, 0.45);
    }

    @media (max-width: 991.98px) {
        .main-nav .navbar-collapse {
            padding-top: 0.5rem;
        }

        .main-nav .nav-link {
            padding-left: 0;
        }
    }
</style>
