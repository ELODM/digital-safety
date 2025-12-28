@props([
    'variant' => 'primary',
    'size' => 'md'
])

@php
    $variantClasses = [
        'primary' => 'badge-primary',
        'success' => 'badge-success',
        'warning' => 'badge-warning',
        'danger' => 'badge-danger',
        'info' => 'badge-info',
        'secondary' => 'badge-secondary',
    ];
    
    $sizeClasses = [
        'sm' => 'text-xs px-2 py-0.5',
        'md' => 'text-xs px-2.5 py-0.5',
        'lg' => 'text-sm px-3 py-1',
    ];
    
    $classes = 'badge ' . ($variantClasses[$variant] ?? $variantClasses['primary']) . ' ' . ($sizeClasses[$size] ?? $sizeClasses['md']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>

