@props([
    'label' => '',
    'value' => '',
    'icon' => 'chart-bar',
    'color' => 'primary',
    'trend' => null,
    'trendUp' => true
])

@php
    $colorClasses = [
        'primary' => 'bg-primary-100 text-primary-600 dark:bg-primary-900/30 dark:text-primary-400',
        'danger' => 'bg-danger-100 text-danger-600 dark:bg-danger-900/30 dark:text-danger-400',
        'warning' => 'bg-warning-100 text-warning-600 dark:bg-warning-900/30 dark:text-warning-400',
        'info' => 'bg-info-100 text-info-600 dark:bg-info-900/30 dark:text-info-400',
        'success' => 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400',
    ];
    $iconBgClass = $colorClasses[$color] ?? $colorClasses['primary'];
@endphp

<div class="stat-card group hover:shadow-elevated transition-all duration-300">
    <div class="stat-card-icon {{ $iconBgClass }}">
        <x-icon :name="$icon" class="w-6 h-6" />
    </div>
    <div class="stat-card-content">
        <p class="stat-card-label">{{ $label }}</p>
        <div class="flex items-end gap-2">
            <p class="stat-card-value">{{ $value }}</p>
            @if($trend)
                <span class="text-sm font-medium {{ $trendUp ? 'text-green-600' : 'text-danger-600' }} flex items-center gap-0.5 mb-1">
                    @if($trendUp)
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                        </svg>
                    @else
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                        </svg>
                    @endif
                    {{ $trend }}
                </span>
            @endif
        </div>
    </div>
</div>

