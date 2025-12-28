@props([
    'variant' => 'info',
    'title' => null,
    'dismissible' => false
])

@php
    $variantClasses = [
        'success' => 'alert-success',
        'warning' => 'alert-warning',
        'danger' => 'alert-danger',
        'info' => 'alert-info',
    ];
    
    $iconMap = [
        'success' => 'check-circle',
        'warning' => 'exclamation-triangle',
        'danger' => 'x-circle',
        'info' => 'info',
    ];
    
    $classes = 'alert ' . ($variantClasses[$variant] ?? $variantClasses['info']);
@endphp

<div {{ $attributes->merge(['class' => $classes]) }} x-data="{ show: true }" x-show="show" x-transition>
    <x-icon :name="$iconMap[$variant] ?? 'info'" class="w-5 h-5 flex-shrink-0 mt-0.5" />
    <div class="flex-1">
        @if($title)
            <h4 class="font-semibold mb-1">{{ $title }}</h4>
        @endif
        <div class="text-sm">{{ $slot }}</div>
    </div>
    @if($dismissible)
        <button @click="show = false" class="p-1 hover:opacity-70 transition-opacity">
            <x-icon name="x-mark" class="w-4 h-4" />
        </button>
    @endif
</div>

