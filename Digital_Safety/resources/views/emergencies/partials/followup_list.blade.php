<x-card title="Historique des urgences" :padding="false">
    @if(isset($emergencies) && $emergencies->count())
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Site</th>
                        <th>Sévérité</th>
                        <th>Déclarant</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($emergencies as $emergency)
                        <tr>
                            <td class="font-medium">#{{ $emergency->id }}</td>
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
                            <td class="text-secondary-500">{{ \Carbon\Carbon::parse($emergency->date_time)->format('d/m/Y') }}</td>
                            <td class="text-secondary-500">{{ \Carbon\Carbon::parse($emergency->date_time)->format('H:i') }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('emergencies.show', $emergency->id) }}" class="btn btn-ghost btn-sm" title="Voir">
                                        <x-icon name="eye" class="w-4 h-4" />
                                    </a>
                                    <a href="{{ route('emergencies.edit', $emergency->id) }}" class="btn btn-ghost btn-sm" title="Modifier">
                                        <x-icon name="pencil" class="w-4 h-4" />
                                    </a>
                                </div>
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
