<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
    {{-- Formulaire de déclaration --}}
    <x-card title="Déclarer une urgence" subtitle="Signalez un nouveau cas d'urgence">
        <form action="{{ route('emergencies.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-select name="type" label="Type d'urgence" :options="['Fuite' => 'Fuite', 'Incendie' => 'Incendie', 'Gaz' => 'Fuite de gaz', 'Autre' => 'Autre']" required />
                
                <x-select name="site" label="Site" :options="['Utilités' => 'Utilités', 'Production' => 'Production', 'Stockage' => 'Stockage']" required />
                
                <x-input name="location" label="Lieu exact" placeholder="Ex: Bâtiment A, Zone 3" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-input type="datetime-local" name="date_time" label="Date et heure" required />
                
                <x-select name="reported_by" label="Déclaré par">
                    @foreach($users ?? [] as $user)
                        <option value="{{ $user->name }}">{{ $user->name }}</option>
                    @endforeach
                </x-select>
                
                <x-select name="severity" label="Sévérité" :options="['Mineure' => 'Mineure', 'Majeure' => 'Majeure', 'Critique' => 'Critique']" required />
            </div>

            <div class="input-group">
                <label for="description" class="label">Description</label>
                <textarea id="description" name="description" rows="3" class="input" placeholder="Décrivez brièvement la situation d'urgence..."></textarea>
            </div>

            <div class="input-group">
                <label class="label">Pièces jointes</label>
                <input type="file" name="attachments[]" multiple
                       class="block w-full text-sm text-secondary-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
            </div>

            <div class="space-y-2">
                <label class="label">Actions préliminaires</label>
                <div class="grid grid-cols-2 gap-2">
                    @foreach (['Isolation de la zone', 'Évacuation du personnel', "Coupure d'énergie", 'Mise en garde autour'] as $action)
                        <label class="flex items-center gap-2 text-sm text-secondary-700 dark:text-secondary-300">
                            <input type="checkbox" name="preliminary_actions[]" value="{{ $action }}" 
                                   class="rounded border-secondary-300 text-primary-600 focus:ring-primary-500">
                            {{ $action }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn btn-primary flex-1">
                    <x-icon name="plus" class="w-4 h-4" />
                    Soumettre l'urgence
                </button>
                <button type="reset" class="btn btn-secondary">
                    Réinitialiser
                </button>
            </div>
        </form>
    </x-card>

    {{-- Historique des urgences --}}
    <x-card title="Historique des urgences" :padding="false">
        @if(isset($emergencies) && $emergencies->count())
            <div class="overflow-x-auto max-h-96 scrollbar-thin">
                <table class="table">
                    <thead class="sticky top-0 bg-secondary-50 dark:bg-secondary-800">
                        <tr>
                            <th>Type</th>
                            <th>Site</th>
                            <th>Sévérité</th>
                            <th>Par</th>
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
                                            'major', 'majeure' => 'warning',
                                            default => 'success'
                                        };
                                    @endphp
                                    <x-badge :variant="$severityVariant">{{ strtoupper($emergency->severity) }}</x-badge>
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
                    title="Aucune urgence" 
                    description="Aucune urgence enregistrée pour le moment"
                    icon="bell"
                />
            </div>
        @endif
    </x-card>
</div>
