<div class="breadcrumb-bar">
    <ol class="breadcrumb-custom">
        <li><a href="{{ route('dashboard') }}"><i class="fas fa-home me-1"></i>Dashboard</a></li>
        @foreach($crumbs as $crumb)
            @if(isset($crumb['route']))
                <li><a href="{{ route($crumb['route']) }}">{{ $crumb['label'] }}</a></li>
            @else
                <li class="active">{{ $crumb['label'] }}</li>
            @endif
        @endforeach
    </ol>
    @if(isset($actions))
    <div class="quick-actions">
        {{ $actions }}
    </div>
    @endif
</div>
