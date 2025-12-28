@extends('incidents.layout')

@section('content')
<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">Gestion des Incidents</h1>
            <p class="text-secondary-500 dark:text-secondary-400 mt-1">Déclarez, analysez et suivez les incidents</p>
        </div>
    </div>

    {{-- Tabs Navigation --}}
    <div x-data="{ tab: 'declare' }">
        {{-- Mobile: Horizontal scrollable tabs --}}
        <div class="tabs-mobile sm:flex sm:flex-wrap sm:gap-1 p-1 bg-secondary-100 dark:bg-secondary-800 rounded-xl mb-6">
            <button @click="tab = 'declare'" 
                    :class="tab === 'declare' ? 'bg-white dark:bg-secondary-700 shadow-sm text-secondary-900 dark:text-white' : 'text-secondary-600 dark:text-secondary-400 hover:text-secondary-900 dark:hover:text-white'" 
                    class="flex-shrink-0 sm:flex-1 px-4 py-3 sm:py-2.5 text-sm font-medium rounded-lg transition-all duration-200">
                <span class="flex items-center justify-center gap-2">
                    <x-icon name="bolt" class="w-5 h-5 sm:w-4 sm:h-4" />
                    <span class="whitespace-nowrap">Déclarer</span>
                </span>
            </button>
            <button @click="tab = 'intervention'" 
                    :class="tab === 'intervention' ? 'bg-white dark:bg-secondary-700 shadow-sm text-secondary-900 dark:text-white' : 'text-secondary-600 dark:text-secondary-400 hover:text-secondary-900 dark:hover:text-white'" 
                    class="flex-shrink-0 sm:flex-1 px-4 py-3 sm:py-2.5 text-sm font-medium rounded-lg transition-all duration-200">
                <span class="flex items-center justify-center gap-2">
                    <x-icon name="clipboard" class="w-5 h-5 sm:w-4 sm:h-4" />
                    <span class="whitespace-nowrap">Intervention</span>
                </span>
            </button>
            <button @click="tab = 'analysis'" 
                    :class="tab === 'analysis' ? 'bg-white dark:bg-secondary-700 shadow-sm text-secondary-900 dark:text-white' : 'text-secondary-600 dark:text-secondary-400 hover:text-secondary-900 dark:hover:text-white'" 
                    class="flex-shrink-0 sm:flex-1 px-4 py-3 sm:py-2.5 text-sm font-medium rounded-lg transition-all duration-200">
                <span class="flex items-center justify-center gap-2">
                    <x-icon name="chart-bar" class="w-5 h-5 sm:w-4 sm:h-4" />
                    <span class="whitespace-nowrap">Analyse</span>
                </span>
            </button>
            <button @click="tab = 'recommendation'" 
                    :class="tab === 'recommendation' ? 'bg-white dark:bg-secondary-700 shadow-sm text-secondary-900 dark:text-white' : 'text-secondary-600 dark:text-secondary-400 hover:text-secondary-900 dark:hover:text-white'" 
                    class="flex-shrink-0 sm:flex-1 px-4 py-3 sm:py-2.5 text-sm font-medium rounded-lg transition-all duration-200">
                <span class="flex items-center justify-center gap-2">
                    <x-icon name="check-circle" class="w-5 h-5 sm:w-4 sm:h-4" />
                    <span class="whitespace-nowrap">Recommandations</span>
                </span>
            </button>
        </div>

        {{-- Section Déclaration --}}
        <div x-show="tab === 'declare'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-cloak>
            @include('incidents.partials.declare', ['emergencies' => $emergencies])
        </div>

        {{-- Section Intervention --}}
        <div x-show="tab === 'intervention'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-cloak>
            @include('incidents.partials.intervention')
        </div>

        {{-- Section Analyse --}}
        <div x-show="tab === 'analysis'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-cloak>
            @include('incidents.partials.analysis')
        </div>

        {{-- Section Recommandation --}}
        <div x-show="tab === 'recommendation'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-cloak>
            @include('incidents.partials.recommendation')
        </div>
    </div>
</div>
@endsection
