<div class="mb-3">
    @if(isset($label))
    <label for="{{ $name }}" class="form-label fw-medium">
        {{ $label }}
        @if(isset($required)) <span class="text-danger">*</span> @endif
    </label>
    @endif
    <div class="input-group">
        @if(isset($icon))
        <span class="input-group-text bg-light border-end-0">
            <i class="fas fa-{{ $icon }} text-muted"></i>
        </span>
        @endif
        {{ $slot }}
        @if(isset($help))
        <div class="form-text">{{ $help }}</div>
        @endif
    </div>
    @error($name)
    <div class="invalid-feedback d-flex align-items-center gap-1">
        <i class="fas fa-exclamation-circle"></i> {{ $message }}
    </div>
    @enderror
</div>
