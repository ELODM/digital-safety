@props([
    'label' => null,
    'name' => '',
    'options' => [],
    'selected' => null,
    'placeholder' => 'Sélectionner...',
    'error' => null,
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
    
    <select
        name="{{ $name }}"
        id="{{ $name }}"
        {{ $attributes->merge(['class' => 'select' . ($error ? ' input-error' : '')]) }}
        @if($required) required @endif
    >
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach($options as $value => $text)
            <option value="{{ $value }}" @if($selected == $value) selected @endif>{{ $text }}</option>
        @endforeach
        {{ $slot }}
    </select>
    
    @if($error)
        <p class="text-sm text-danger-600 mt-1">{{ $error }}</p>
    @endif
</div>

