@props([
    'name' => 'modal',
    'title' => '',
    'maxWidth' => 'lg'
])

@php
    $maxWidthClasses = [
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
    ];
    $widthClass = $maxWidthClasses[$maxWidth] ?? $maxWidthClasses['lg'];
@endphp

<div 
    x-data="{ open: false }"
    x-on:open-modal.window="if ($event.detail === '{{ $name }}') open = true"
    x-on:close-modal.window="if ($event.detail === '{{ $name }}') open = false"
    x-on:keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 overflow-y-auto"
>
    <!-- Backdrop -->
    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-secondary-900/75 dark:bg-black/75"
        @click="open = false"
    ></div>
    
    <!-- Modal -->
    <div class="flex min-h-full items-center justify-center p-4">
        <div 
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative w-full {{ $widthClass }} bg-white dark:bg-secondary-800 rounded-2xl shadow-xl"
            @click.away="open = false"
        >
            <!-- Header -->
            @if($title)
                <div class="flex items-center justify-between px-6 py-4 border-b border-secondary-200 dark:border-secondary-700">
                    <h3 class="text-lg font-semibold text-secondary-900 dark:text-white">{{ $title }}</h3>
                    <button @click="open = false" class="p-1 text-secondary-400 hover:text-secondary-600 dark:hover:text-secondary-300 transition-colors">
                        <x-icon name="x-mark" class="w-5 h-5" />
                    </button>
                </div>
            @endif
            
            <!-- Content -->
            <div class="p-6">
                {{ $slot }}
            </div>
            
            <!-- Footer -->
            @isset($footer)
                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-secondary-200 dark:border-secondary-700">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>

