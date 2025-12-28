<div class="space-y-6">
    <x-card title="Nouvelle Analyse" subtitle="Analyser un incident">
        <form action="{{ route('analyses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            
            <input type="hidden" name="incident_id" value="{{ $incidents->first()->id ?? '' }}">

            <x-input name="methodology" label="Méthodologie" placeholder="Ex : 5 Why, Ishikawa..." />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="input-group">
                    <label for="immediate_cause" class="label">Cause immédiate <span class="text-danger-500">*</span></label>
                    <textarea id="immediate_cause" name="immediate_cause" rows="3" class="input" required placeholder="Décrivez la cause immédiate..."></textarea>
                </div>
                <div class="input-group">
                    <label for="root_cause" class="label">Cause racine <span class="text-danger-500">*</span></label>
                    <textarea id="root_cause" name="root_cause" rows="3" class="input" required placeholder="Décrivez la cause racine..."></textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="input-group">
                    <label for="impact" class="label">Impact</label>
                    <textarea id="impact" name="impact" rows="3" class="input" placeholder="Décrivez l'impact..."></textarea>
                </div>
                <div class="input-group">
                    <label for="recommendation_summary" class="label">Résumé des recommandations</label>
                    <textarea id="recommendation_summary" name="recommendation_summary" rows="3" class="input" placeholder="Résumez les recommandations..."></textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="input-group">
                    <label class="label">Fichier (photo, rapport...)</label>
                    <input type="file" name="file" class="block w-full text-sm text-secondary-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                </div>
                <x-input type="date" name="analyzed_at" label="Date d'analyse" />
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check-circle" class="w-4 h-4" />
                    Enregistrer l'analyse
                </button>
            </div>
        </form>
    </x-card>

    @if(isset($analyses) && $analyses->count())
        <x-card title="Analyses enregistrées" :padding="false">
            <div class="divide-y divide-secondary-200 dark:divide-secondary-700">
                @foreach($analyses as $analysis)
                    <div class="p-4 hover:bg-secondary-50 dark:hover:bg-secondary-800/50 transition-colors">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <p class="font-medium text-secondary-900 dark:text-white">
                                    {{ $analysis->methodology ?? 'Méthodologie non précisée' }}
                                </p>
                                <p class="text-sm text-secondary-500">
                                    {{ \Carbon\Carbon::parse($analysis->analyzed_at)->format('d/m/Y') ?? 'Date non précisée' }}
                                </p>
                            </div>
                            @if($analysis->file)
                                <a href="{{ Storage::url($analysis->file) }}" target="_blank" class="btn btn-ghost btn-sm">
                                    <x-icon name="download" class="w-4 h-4" />
                                    Fichier
                                </a>
                            @endif
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-xs font-medium text-secondary-500 uppercase">Cause immédiate</p>
                                <p class="text-secondary-700 dark:text-secondary-300 mt-1">{{ $analysis->immediate_cause }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-secondary-500 uppercase">Cause racine</p>
                                <p class="text-secondary-700 dark:text-secondary-300 mt-1">{{ $analysis->root_cause }}</p>
                            </div>
                            @if($analysis->impact)
                                <div>
                                    <p class="text-xs font-medium text-secondary-500 uppercase">Impact</p>
                                    <p class="text-secondary-700 dark:text-secondary-300 mt-1">{{ $analysis->impact }}</p>
                                </div>
                            @endif
                            @if($analysis->recommendation_summary)
                                <div>
                                    <p class="text-xs font-medium text-secondary-500 uppercase">Recommandations</p>
                                    <p class="text-secondary-700 dark:text-secondary-300 mt-1">{{ $analysis->recommendation_summary }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </x-card>
    @else
        <x-card>
            <x-empty-state 
                title="Aucune analyse" 
                description="Créez une analyse pour cet incident"
                icon="chart-bar"
            />
        </x-card>
    @endif
</div>

