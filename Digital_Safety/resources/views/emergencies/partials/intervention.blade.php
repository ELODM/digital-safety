<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
    <x-card title="Nouvelle intervention" subtitle="Enregistrer une intervention d'urgence">
        <form action="{{ route('interventions.store') }}" method="POST" class="space-y-4">
            @csrf
            
            @if(isset($emergency) && $emergency)
                <input type="hidden" name="emergency_id" value="{{ $emergency->id }}">
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="equipe" label="Nom de l'équipe" placeholder="Ex: Équipe Alpha" required />
                <x-input name="action" label="Action entreprise" placeholder="Ex: Évacuation, coupure..." required />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input type="datetime-local" name="debut" label="Début de l'intervention" required />
                <x-input type="datetime-local" name="fin" label="Fin de l'intervention" />
            </div>

            <div class="input-group">
                <label for="observations" class="label">Observations</label>
                <textarea id="observations" name="observations" rows="3" class="input" placeholder="Ex: situation stabilisée, mesures prises..."></textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check-circle" class="w-4 h-4" />
                    Enregistrer l'intervention
                </button>
            </div>
        </form>
    </x-card>

    <x-card title="Historique des interventions" :padding="false">
        @php
            $interventions = isset($emergency) && $emergency ? $emergency->interventions : collect();
        @endphp
        
        @if($interventions && $interventions->count())
            <div class="overflow-x-auto max-h-96 scrollbar-thin">
                <table class="table">
                    <thead class="sticky top-0 bg-secondary-50 dark:bg-secondary-800">
                        <tr>
                            <th>Équipe</th>
                            <th>Action</th>
                            <th>Début</th>
                            <th>Fin</th>
                            <th>Observations</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($interventions as $intervention)
                            <tr>
                                <td class="font-medium text-secondary-900 dark:text-white">{{ $intervention->equipe }}</td>
                                <td>{{ $intervention->action }}</td>
                                <td class="text-secondary-500">{{ $intervention->debut }}</td>
                                <td class="text-secondary-500">{{ $intervention->fin ?? '-' }}</td>
                                <td class="max-w-xs truncate">{{ $intervention->observations ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-6">
                <x-empty-state 
                    title="Aucune intervention" 
                    description="Aucune intervention enregistrée pour cette urgence"
                    icon="clipboard"
                />
            </div>
        @endif
    </x-card>
</div>
