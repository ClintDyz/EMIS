<nav class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-soft-primary d-lg-none" id="sidebarToggle" type="button">
            <i class="fas fa-bars"></i>
        </button>
        <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
    </div>

    <div class="navbar-end">
        <button class="dark-mode-toggle" id="darkModeToggle" title="Toggle Dark Mode">
            <i class="fas fa-moon"></i>
        </button>

        <div class="dropdown">
            <button class="btn btn-sm btn-soft-primary position-relative" data-bs-toggle="dropdown">
                <i class="fas fa-bell"></i>
                @if(isset($unreadCount) && $unreadCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.5rem;">
                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                    </span>
                @endif
            </button>
            <div class="dropdown-menu dropdown-menu-end notif-dropdown">
                <div class="notif-header d-flex justify-content-between">
                    <span>Notifications</span>
                    <a href="{{ route('notifications.index') }}" class="text-decoration-none small">View All</a>
                </div>
                @php
                    $recentNotifs = \App\Models\Notification::latest()->take(5)->get() ?? collect();
                @endphp
                @forelse($recentNotifs as $notif)
                <div class="notif-item d-flex gap-2 align-items-start">
                    <i class="fas fa-circle mt-1" style="font-size:.4rem;color:{{ $notif->read_at ? '#adb5bd' : 'var(--primary)' }}"></i>
                    <div>
                        <div class="small">{{ $notif->message }}</div>
                        <div class="text-muted" style="font-size:.7rem;">{{ $notif->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                @empty
                <div class="notif-item text-center text-muted small">No notifications</div>
                @endforelse
            </div>
        </div>

        <div class="dropdown">
            <button class="btn btn-sm btn-soft-primary d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                <i class="fas fa-user-circle"></i>
                <span class="d-none d-md-inline">{{ Auth::user()->first_name }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item" type="submit"><i class="fas fa-sign-out-alt me-2"></i>Log Out</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
