<nav class="navbar navbar-expand navbar-light bg-white shadow-sm px-4">
    <div class="d-flex justify-content-between w-100">
        <div class="navbar-brand d-flex align-items-center">
            <span class="fw-bold">@yield('page-title', 'Dashboard')</span>
        </div>
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                {{ Auth::user()->name }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item" type="submit">Log Out</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
