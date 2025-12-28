@if($analysis && $analysis->recommendations && $analysis->recommendations->count())
    <h3 class="text-sm font-semibold mt-4">📋 Recommandations liées à : {{ $analysis->methodology ?? 'Analyse' }}</h3>
    <table class="w-full text-sm table-auto mt-2 border">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-2 py-1">Description</th>
                <th class="px-2 py-1">Priorité</th>
                <th class="px-2 py-1">Assigné à</th>
                <th class="px-2 py-1">Échéance</th>
                <th class="px-2 py-1">Statut</th>
                <th class="px-2 py-1">Fichier</th>
            </tr>
        </thead>
        <tbody>
            @foreach($analysis->recommendations as $rec)
                <tr>
                    <td class="px-2 py-1">{{ $rec->description }}</td>
                    <td class="px-2 py-1">{{ $rec->priority }}</td>
                    <td class="px-2 py-1">{{ $rec->assignedTo->name ?? '—' }}</td>
                    <td class="px-2 py-1">{{ \Carbon\Carbon::parse($rec->due_date)->format('d/m/Y') ?? '—' }}</td>
                    <td class="px-2 py-1">
                        <span class="px-2 py-1 rounded-full text-xs
                            @if($rec->status === 'Non traitée') bg-red-100 text-red-600
                            @elseif($rec->status === 'En cours') bg-yellow-100 text-yellow-700
                            @else bg-green-100 text-green-700
                            @endif">
                            {{ $rec->status }}
                        </span>
                    </td>
                    <td class="px-2 py-1">
                        @if($rec->file)
                            <a href="{{ Storage::url($rec->file) }}" class="text-blue-600 hover:underline" target="_blank">Voir</a>
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
