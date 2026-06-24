<div class="stat-card card bg-{{ $color ?? 'primary' }} text-white h-100">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <div class="stat-value">{{ $value }}</div>
                <div class="stat-label">{{ $label }}</div>
            </div>
            <div class="stat-icon" style="background: rgba(255,255,255,.15);">
                <i class="fas fa-{{ $icon ?? 'chart-bar' }}"></i>
            </div>
        </div>
        @if(isset($trend))
        <div class="mt-2 small" style="opacity:.8;">
            <i class="fas fa-{{ $trend >= 0 ? 'arrow-up' : 'arrow-down' }} me-1"></i>
            {{ abs($trend) }}% from last month
        </div>
        @endif
    </div>
</div>
