<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6" x-data="{ selected: null }">
    {{-- Liste des urgences --}}
    <x-card title="Sélectionner une urgence" subtitle="Cliquez pour voir le suivi">
        <div class="space-y-2 max-h-96 overflow-y-auto scrollbar-thin">
            @foreach ($emergenciesFormatted ?? [] as $em)
                <button @click="selected = {{ $em['id'] }}"
                        class="w-full text-left px-4 py-3 rounded-lg border transition-all duration-200"
                        :class="selected === {{ $em['id'] }} ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : 'border-secondary-200 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-800'">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="font-medium text-secondary-900 dark:text-white">Urgence #{{ $em['id'] }}</span>
                            <span class="text-secondary-500 dark:text-secondary-400 ml-2">– {{ $em['type'] }}</span>
                        </div>
                        @php
                            $severityVariant = match(strtolower($em['severity'] ?? '')) {
                                'critical', 'critique' => 'danger',
                                'major', 'majeure' => 'warning',
                                default => 'success'
                            };
                        @endphp
                        <x-badge :variant="$severityVariant">{{ $em['severity'] }}</x-badge>
                    </div>
                    <div class="text-sm text-secondary-500 dark:text-secondary-400 mt-1">
                        {{ $em['site'] }} • {{ $em['date'] }}
                    </div>
                </button>
            @endforeach
        </div>
    </x-card>

    {{-- Timeline de suivi --}}
    <x-card title="Suivi de l'urgence">
        @foreach ($emergenciesFormatted ?? [] as $em)
            <div x-show="selected === {{ $em['id'] }}" x-transition class="space-y-4">
                <div class="flex items-center justify-between pb-4 border-b border-secondary-200 dark:border-secondary-700">
                    <h3 class="text-lg font-semibold text-secondary-900 dark:text-white">Urgence #{{ $em['id'] }}</h3>
                    <span class="text-sm text-secondary-500">{{ $em['date'] }} à {{ $em['time'] }}</span>
                </div>

                @if(count($em['histories']) > 0)
                    <div class="relative">
                        <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-primary-200 dark:bg-primary-800"></div>
                        
                        <div class="space-y-6">
                            @foreach ($em['histories'] as $step)
                                @php
                                    $hasDueDate = isset($step['due_date']) && $step['due_date'];
                                    $isOverdue = $step['status'] !== 'Completed' && $hasDueDate && \Carbon\Carbon::now()->gt($step['due_date']);
                                    $initial = strtoupper(substr($step['user'], 0, 1));
                                    $statusLabel = match($step['status']) {
                                        'To Do' => 'Déclarée',
                                        'In Progress' => 'En cours',
                                        'Completed' => 'Terminée',
                                        default => $step['status']
                                    };
                                    $statusVariant = match($step['status']) {
                                        'Completed' => 'success',
                                        'In Progress' => 'warning',
                                        default => 'secondary'
                                    };
                                @endphp
                                
                                <div class="relative pl-10">
                                    {{-- Point de timeline --}}
                                    <div class="absolute left-2.5 w-3 h-3 rounded-full border-2 border-primary-500 bg-white dark:bg-secondary-900"></div>
                                    
                                    <div class="bg-secondary-50 dark:bg-secondary-800 rounded-lg p-4">
                                        <div class="flex items-start justify-between mb-2">
                                            <div class="flex items-center gap-2">
                                                <div class="w-8 h-8 rounded-full bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center text-sm font-semibold text-primary-700 dark:text-primary-400">
                                                    {{ $initial }}
                                                </div>
                                                <div>
                                                    <p class="font-medium text-secondary-900 dark:text-white">{{ $step['user'] }}</p>
                                                    <p class="text-xs text-secondary-500">{{ $step['role'] }}</p>
                                                </div>
                                            </div>
                                            <span class="text-xs text-secondary-500">{{ $step['date'] }} • {{ $step['time'] }}</span>
                                        </div>
                                        
                                        <h4 class="font-medium text-secondary-900 dark:text-white mb-1">{{ $step['task'] ?? 'Étape' }}</h4>
                                        
                                        <div class="flex items-center gap-2 mb-2">
                                            <x-badge :variant="$statusVariant">{{ $statusLabel }}</x-badge>
                                            @if($isOverdue)
                                                <x-badge variant="danger">Échéance dépassée</x-badge>
                                            @endif
                                        </div>
                                        
                                        @if($step['comment'])
                                            <p class="text-sm text-secondary-600 dark:text-secondary-400">{{ $step['comment'] }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <x-empty-state 
                        title="Aucune progression" 
                        description="Aucune progression enregistrée pour cette urgence"
                        icon="clock"
                    />
                @endif
            </div>
        @endforeach
        
        <div x-show="selected === null" class="text-center py-8">
            <x-empty-state 
                title="Sélectionnez une urgence" 
                description="Cliquez sur une urgence pour voir son suivi"
                icon="list-bullet"
            />
        </div>
    </x-card>
</div>
