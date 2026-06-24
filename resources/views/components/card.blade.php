<div class="card {{ $class ?? '' }}" {!! isset($id) ? 'id="'.$id.'"' : '' !!}>
    @if(isset($header) || isset($title) || isset($action))
    <div class="card-header">
        <span>{{ $title ?? $header ?? '' }}</span>
        @if(isset($action))
        <div>{{ $action }}</div>
        @endif
    </div>
    @endif
    <div class="card-body {{ $bodyClass ?? '' }}">
        {{ $slot }}
    </div>
    @if(isset($footer))
    <div class="card-footer">
        {{ $footer }}
    </div>
    @endif
</div>
