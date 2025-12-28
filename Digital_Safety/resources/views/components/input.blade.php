@props([
    'label' => null,
    'name' => '',
    'type' => 'text',
    'placeholder' => '',
    'error' => null,
    'hint' => null,
    'required' => false
])

<div class="input-group">
    @if($label)
        <label for="{{ $name }}" class="label">
            {{ $label }}
            @if($required)
                <span class="text-danger-500">*</span>
            @endif
        </label>
    @endif
    
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => 'input' . ($error ? ' input-error' : '')]) }}
        @if($required) required @endif
    />
    
    @if($error)
        <p class="text-sm text-danger-600 mt-1">{{ $error }}</p>
    @elseif($hint)
        <p class="text-sm text-secondary-500 mt-1">{{ $hint }}</p>
    @endif
</div>

