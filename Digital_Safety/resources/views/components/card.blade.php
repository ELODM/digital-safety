@props([
    'title' => null,
    'subtitle' => null,
    'padding' => true,
    'header' => null,
    'footer' => null
])

<div {{ $attributes->merge(['class' => 'card']) }}>
    @if($title || $header)
        <div class="card-header">
            @if($header)
                {{ $header }}
            @else
                <h3 class="text-lg font-semibold text-secondary-900 dark:text-white">{{ $title }}</h3>
                @if($subtitle)
                    <p class="text-sm text-secondary-500 dark:text-secondary-400 mt-0.5">{{ $subtitle }}</p>
                @endif
            @endif
        </div>
    @endif
    
    <div class="{{ $padding ? 'card-body' : '' }}">
        {{ $slot }}
    </div>
    
    @if($footer)
        <div class="card-footer">
            {{ $footer }}
        </div>
    @endif
</div>

