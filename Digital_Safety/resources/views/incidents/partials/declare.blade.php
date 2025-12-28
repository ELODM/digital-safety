<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
    <x-card title="Déclarer un incident" subtitle="Formulaire de déclaration">
        <form action="{{ route('incidents.store') }}" method="POST" class="space-y-4">
            @csrf
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="type_incendie" label="Type d'incident" placeholder="Ex: Électrique, Chimique..." required />
                <x-input name="categorie" label="Catégorie" placeholder="Ex: Sécurité, Environnement..." required />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input type="datetime-local" name="date_heure" label="Date et heure" required />
                <x-input name="repondre_par" label="Déclaré par" placeholder="Nom du déclarant" required />
            </div>

            <div class="input-group">
                <label for="description" class="label">Description <span class="text-danger-500">*</span></label>
                <textarea id="description" name="description" rows="3" class="input" required placeholder="Décrivez l'incident..."></textarea>
            </div>

            <x-select name="site_id" label="Site" required>
                <option value="">-- Choisir un site --</option>
                @foreach($sites ?? [] as $site)
                    <option value="{{ $site->id }}">{{ $site->name ?? $site->nom }}</option>
                @endforeach
            </x-select>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="action_prealable" label="Action préalable" placeholder="Actions immédiates prises" />
                <x-select name="criticite" label="Criticité" :options="['Minime' => 'Minime', 'Modérée' => 'Modérée', 'Élevée' => 'Élevée', 'Critique' => 'Critique']" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="duree" label="Durée" placeholder="Ex: 5 mn, 10 mn" />
                <x-select name="severite" label="Sévérité" :options="['Minime' => 'Minime', 'Modérée' => 'Modérée', 'Sévère' => 'Sévère', 'Critique' => 'Critique']" />
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="plus" class="w-4 h-4" />
                    Soumettre l'incident
                </button>
            </div>
        </form>
    </x-card>

    <x-card title="Historique des incidents" :padding="false">
        @if(isset($emergencies) && $emergencies->count())
            <div class="overflow-x-auto max-h-96 scrollbar-thin">
                <table class="table">
                    <thead class="sticky top-0 bg-secondary-50 dark:bg-secondary-800">
                        <tr>
                            <th>Type</th>
                            <th>Site</th>
                            <th>Sévérité</th>
                            <th>Déclarant</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($emergencies as $emergency)
                            <tr>
                                <td class="font-medium text-secondary-900 dark:text-white">{{ $emergency->type }}</td>
                                <td>{{ $emergency->site }}</td>
                                <td>
                                    @php
                                        $severityVariant = match(strtolower($emergency->severity ?? '')) {
                                            'critical', 'critique' => 'danger',
                                            'major', 'élevée', 'sévère' => 'warning',
                                            default => 'success'
                                        };
                                    @endphp
                                    <x-badge :variant="$severityVariant">{{ strtoupper($emergency->severity ?? 'N/A') }}</x-badge>
                                </td>
                                <td>{{ $emergency->reported_by }}</td>
                                <td class="text-secondary-500">
                                    {{ \Carbon\Carbon::parse($emergency->date_time)->format('d/m/Y H:i') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-6">
                <x-empty-state 
                    title="Aucun incident" 
                    description="Aucun incident enregistré pour le moment"
                    icon="bolt"
                />
            </div>
        @endif
    </x-card>
</div>
