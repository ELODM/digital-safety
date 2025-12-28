@extends('emergencies.layout')

@section('content')
<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">Gestion des Urgences</h1>
            <p class="text-secondary-500 dark:text-secondary-400 mt-1">Gérez les cas d'urgence et leur suivi</p>
        </div>
        <a href="{{ route('emergencies.pdf') }}" class="btn btn-primary">
            <x-icon name="download" class="w-4 h-4" />
            Exporter PDF
        </a>
    </div>

    {{-- Tabs Navigation --}}
    <div x-data="{ tab: 'case' }">
        {{-- Mobile: Horizontal scrollable tabs --}}
        <div class="tabs-mobile sm:flex sm:flex-wrap sm:gap-1 p-1 bg-secondary-100 dark:bg-secondary-800 rounded-xl mb-6">
            <button @click="tab = 'case'" 
                    :class="tab === 'case' ? 'bg-white dark:bg-secondary-700 shadow-sm text-secondary-900 dark:text-white' : 'text-secondary-600 dark:text-secondary-400 hover:text-secondary-900 dark:hover:text-white'" 
                    class="flex-shrink-0 px-4 py-3 sm:py-2.5 text-sm font-medium rounded-lg transition-all duration-200">
                <span class="flex items-center justify-center gap-2">
                    <x-icon name="bell" class="w-5 h-5 sm:w-4 sm:h-4" />
                    <span class="whitespace-nowrap">Case</span>
                </span>
            </button>
            <button @click="tab = 'followup'" 
                    :class="tab === 'followup' ? 'bg-white dark:bg-secondary-700 shadow-sm text-secondary-900 dark:text-white' : 'text-secondary-600 dark:text-secondary-400 hover:text-secondary-900 dark:hover:text-white'" 
                    class="flex-shrink-0 px-4 py-3 sm:py-2.5 text-sm font-medium rounded-lg transition-all duration-200">
                <span class="flex items-center justify-center gap-2">
                    <x-icon name="clock" class="w-5 h-5 sm:w-4 sm:h-4" />
                    <span class="whitespace-nowrap">Follow-up</span>
                </span>
            </button>
            <button @click="tab = 'followup_list'" 
                    :class="tab === 'followup_list' ? 'bg-white dark:bg-secondary-700 shadow-sm text-secondary-900 dark:text-white' : 'text-secondary-600 dark:text-secondary-400 hover:text-secondary-900 dark:hover:text-white'" 
                    class="flex-shrink-0 px-4 py-3 sm:py-2.5 text-sm font-medium rounded-lg transition-all duration-200">
                <span class="flex items-center justify-center gap-2">
                    <x-icon name="list-bullet" class="w-5 h-5 sm:w-4 sm:h-4" />
                    <span class="whitespace-nowrap">Liste</span>
                </span>
            </button>
            <button @click="tab = 'intervention'" 
                    :class="tab === 'intervention' ? 'bg-white dark:bg-secondary-700 shadow-sm text-secondary-900 dark:text-white' : 'text-secondary-600 dark:text-secondary-400 hover:text-secondary-900 dark:hover:text-white'" 
                    class="flex-shrink-0 px-4 py-3 sm:py-2.5 text-sm font-medium rounded-lg transition-all duration-200">
                <span class="flex items-center justify-center gap-2">
                    <x-icon name="clipboard" class="w-5 h-5 sm:w-4 sm:h-4" />
                    <span class="whitespace-nowrap">Intervention</span>
                </span>
            </button>
            <button @click="tab = 'analysis'" 
                    :class="tab === 'analysis' ? 'bg-white dark:bg-secondary-700 shadow-sm text-secondary-900 dark:text-white' : 'text-secondary-600 dark:text-secondary-400 hover:text-secondary-900 dark:hover:text-white'" 
                    class="flex-shrink-0 px-4 py-3 sm:py-2.5 text-sm font-medium rounded-lg transition-all duration-200">
                <span class="flex items-center justify-center gap-2">
                    <x-icon name="chart-bar" class="w-5 h-5 sm:w-4 sm:h-4" />
                    <span class="whitespace-nowrap">Analyse</span>
                </span>
            </button>
            <button @click="tab = 'recommendation'" 
                    :class="tab === 'recommendation' ? 'bg-white dark:bg-secondary-700 shadow-sm text-secondary-900 dark:text-white' : 'text-secondary-600 dark:text-secondary-400 hover:text-secondary-900 dark:hover:text-white'" 
                    class="flex-shrink-0 px-4 py-3 sm:py-2.5 text-sm font-medium rounded-lg transition-all duration-200">
                <span class="flex items-center justify-center gap-2">
                    <x-icon name="check-circle" class="w-5 h-5 sm:w-4 sm:h-4" />
                    <span class="whitespace-nowrap">Recommandations</span>
                </span>
            </button>
        </div>

        {{-- Tab Contents --}}
        <div x-show="tab === 'case'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-cloak>
            @include('emergencies.partials.case')
        </div>

        <div x-show="tab === 'followup'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-cloak>
            @include('emergencies.partials.followup', ['emergencies' => $emergencies, 'emergenciesFormatted' => $emergenciesFormatted ?? []])
        </div>

        <div x-show="tab === 'followup_list'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-cloak>
            @include('emergencies.partials.followup_list')
        </div>

        <div x-show="tab === 'intervention'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-cloak>
            @include('emergencies.partials.intervention', ['emergency' => $emergencies->first() ?? null])
        </div>

        <div x-show="tab === 'analysis'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-cloak>
            @include('emergencies.partials.analysis', ['emergency' => $emergencies->first() ?? null, 'users' => $users ?? [], 'analyses' => $analyses ?? collect()])
        </div>

        <div x-show="tab === 'recommendation'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-cloak>
            <div class="space-y-6">
                @include('emergencies.partials.recommendation-form', [
                    'analysis' => isset($analyses) ? $analyses->first() : null,
                    'users' => $users ?? []
                ])

                @if(isset($analyses))
                    @foreach($analyses as $analysis)
                        @include('emergencies.partials.recommendation-list', ['analysis' => $analysis])
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
