<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-logo text-white">
            <i class="fas fa-microchip"></i>
        </div>
        <span class="brand-text">EMIS</span>
    </div>

    <div class="sidebar-nav">
        <div class="nav-section">Main</div>
        <div class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>
        </div>

        <div class="nav-section">Master Data</div>
        <div class="nav-item">
            <a href="{{ route('offices.index') }}" class="nav-link {{ request()->routeIs('offices.*') ? 'active' : '' }}">
                <i class="fas fa-building"></i>
                <span>Offices</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('suppliers.index') }}" class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                <i class="fas fa-truck"></i>
                <span>Suppliers</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('equipment-categories.index') }}" class="nav-link {{ request()->routeIs('equipment-categories.*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i>
                <span>Categories</span>
            </a>
        </div>

        <div class="nav-section">Equipment</div>
        <div class="nav-item">
            <a href="{{ route('equipments.index') }}" class="nav-link {{ request()->routeIs('equipments.*') ? 'active' : '' }}">
                <i class="fas fa-laptop"></i>
                <span>Equipment</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('assignments.index') }}" class="nav-link {{ request()->routeIs('assignments.*') ? 'active' : '' }}">
                <i class="fas fa-user-check"></i>
                <span>Assignments</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('transfers.index') }}" class="nav-link {{ request()->routeIs('transfers.*') ? 'active' : '' }}">
                <i class="fas fa-exchange-alt"></i>
                <span>Transfers</span>
            </a>
        </div>

        <div class="nav-section">Maintenance</div>
        <div class="nav-item">
            <a href="{{ route('maintenance-schedules.index') }}" class="nav-link {{ request()->routeIs('maintenance-schedules.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-check"></i>
                <span>Schedules</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('maintenance-records.index') }}" class="nav-link {{ request()->routeIs('maintenance-records.*') ? 'active' : '' }}">
                <i class="fas fa-tools"></i>
                <span>Records</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('calibrations.index') }}" class="nav-link {{ request()->routeIs('calibrations.*') ? 'active' : '' }}">
                <i class="fas fa-balance-scale"></i>
                <span>Calibration</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('inspections.index') }}" class="nav-link {{ request()->routeIs('inspections.*') ? 'active' : '' }}">
                <i class="fas fa-search"></i>
                <span>Inspections</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('repairs.index') }}" class="nav-link {{ request()->routeIs('repairs.*') ? 'active' : '' }}">
                <i class="fas fa-wrench"></i>
                <span>Repairs</span>
            </a>
        </div>

        <div class="nav-section">Records</div>
        <div class="nav-item">
            <a href="{{ route('disposals.index') }}" class="nav-link {{ request()->routeIs('disposals.*') ? 'active' : '' }}">
                <i class="fas fa-trash-alt"></i>
                <span>Disposal</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('utilizations.index') }}" class="nav-link {{ request()->routeIs('utilizations.*') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i>
                <span>Utilization</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('documents.index') }}" class="nav-link {{ request()->routeIs('documents.*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i>
                <span>Documents</span>
            </a>
        </div>

        <div class="nav-section">System</div>
        <div class="nav-item">
            <a href="{{ route('notifications.index') }}" class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <i class="fas fa-bell"></i>
                <span>Notifications</span>
                @if(isset($unreadCount) && $unreadCount > 0)
                    <span class="badge bg-danger rounded-pill">{{ $unreadCount }}</span>
                @endif
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('audit-logs.index') }}" class="nav-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                <i class="fas fa-history"></i>
                <span>Audit Logs</span>
            </a>
        </div>
    </div>
</aside>
