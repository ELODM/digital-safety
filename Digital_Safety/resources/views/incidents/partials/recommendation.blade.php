<div class="space-y-6">
    <x-card title="Nouvelle Recommandation" subtitle="Ajouter une action corrective">
        <form action="{{ route('recommendations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="analysis_id" value="{{ $analyses->first()->id ?? '' }}">

            <div class="input-group">
                <label for="description" class="label">Description <span class="text-danger-500">*</span></label>
                <textarea id="description" name="description" rows="3" class="input" required placeholder="Décrivez la recommandation..."></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-select name="priority" label="Priorité" :options="['Basse' => 'Basse', 'Moyenne' => 'Moyenne', 'Élevée' => 'Élevée']" />
                
                <x-select name="assigned_to" label="Responsable assigné">
                    <option value="">-- Choisir un utilisateur --</option>
                    @foreach($users ?? [] as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </x-select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input type="date" name="due_date" label="Échéance" />
                
                <div class="input-group">
                    <label class="label">Pièce jointe</label>
                    <input type="file" name="file" class="block w-full text-sm text-secondary-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check-circle" class="w-4 h-4" />
                    Enregistrer
                </button>
            </div>
        </form>
    </x-card>

    @if(isset($recommendations) && $recommendations->count())
        <x-card title="Recommandations" :padding="false">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Priorité</th>
                            <th>Responsable</th>
                            <th>Échéance</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recommendations as $recommendation)
                            <tr>
                                <td class="max-w-xs truncate">{{ $recommendation->description }}</td>
                                <td>
                                    @php
                                        $priorityVariant = match($recommendation->priority) {
                                            'Élevée' => 'danger',
                                            'Moyenne' => 'warning',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <x-badge :variant="$priorityVariant">{{ $recommendation->priority }}</x-badge>
                                </td>
                                <td>{{ $recommendation->assignedUser->name ?? 'Non assigné' }}</td>
                                <td>{{ $recommendation->due_date ? \Carbon\Carbon::parse($recommendation->due_date)->format('d/m/Y') : '-' }}</td>
                                <td>
                                    @php
                                        $statusVariant = match($recommendation->status ?? 'pending') {
                                            'completed' => 'success',
                                            'in_progress' => 'warning',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <x-badge :variant="$statusVariant">{{ ucfirst($recommendation->status ?? 'En attente') }}</x-badge>
                                </td>
                                <td>
                                    <form action="{{ route('recommendations.updateStatus', $recommendation->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="btn btn-ghost btn-sm" title="Marquer comme terminé">
                                            <x-icon name="check-circle" class="w-4 h-4" />
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    @else
        <x-card>
            <x-empty-state 
                title="Aucune recommandation" 
                description="Ajoutez des recommandations pour les analyses"
                icon="check-circle"
            />
        </x-card>
    @endif
</div>

