<header class="topbar">

    <div class="d-flex align-items-center gap-3">

        <button
            class="btn btn-light d-lg-none"
            type="button"
            aria-label="Toggle navigation"
            onclick="document.getElementById('sidebar').classList.toggle('show')"
        >
            <i class="bi bi-list"></i>
        </button>

        <div class="topbar-title">
            @yield('title', 'Dashboard')
        </div>

    </div>

    <div class="dropdown">

        <button
            class="account-button dropdown-toggle"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            type="button"
        >

            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}
            </div>

            <div class="account-details">

                <span class="account-name">
                    {{ auth()->user()->first_name }}
                    {{ auth()->user()->last_name }}
                </span>

                <span class="account-role">
                    {{ auth()->user()->roles
                        ->pluck('name')
                        ->map(fn ($role) => ucwords(str_replace('_', ' ', $role)))
                        ->implode(', ') }}
                </span>

            </div>

        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow-sm">

            <li>
                <a class="dropdown-item"
                   href="{{ route('profile.edit') }}">

                    <i class="bi bi-person me-2"></i>
                    My Profile

                </a>
            </li>

            <li><hr class="dropdown-divider"></li>

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button class="dropdown-item text-danger"
                            type="submit">

                        <i class="bi bi-box-arrow-right me-2"></i>
                        Logout

                    </button>

                </form>
            </li>

        </ul>

    </div>

</header>