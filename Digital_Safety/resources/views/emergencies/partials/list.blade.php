<div class="mt-8">
    <h2 class="text-lg font-semibold mb-3">Historique des urgences</h2>

    @if($emergencies->isEmpty())
        <p class="text-gray-500">Aucune urgence enregistrée.</p>
    @else
        <table class="table-auto w-full border">
            <thead>
                <tr class="bg-gray-100 text-xs text-left">
                    <th class="p-2">Type</th>
                    <th class="p-2">Site</th>
                    <th class="p-2">Gravité</th>
                    <th class="p-2">Par</th>
                    <th class="p-2">Date</th>
                    <th class="p-2">Heure</th>
                </tr>
            </thead>
            <tbody>
                @foreach($emergencies as $emergency)
                    <tr class="text-xs border-b">
                        <td class="p-2">{{ $emergency->type }}</td>
                        <td class="p-2">{{ $emergency->site }}</td>
                        <td class="p-2">
                            <span class="px-2 py-1 rounded text-white {{ $emergency->severity === 'Critical' ? 'bg-red-500' : ($emergency->severity === 'Major' ? 'bg-yellow-500' : 'bg-green-500') }}">
                                {{ strtoupper($emergency->severity) }}
                            </span>
                        </td>
                        <td class="p-2">{{ $emergency->reported_by }}</td>
                        <td class="p-2">{{ \Carbon\Carbon::parse($emergency->date_time)->format('d/m/Y') }}</td>
                        <td class="p-2">{{ \Carbon\Carbon::parse($emergency->date_time)->format('H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>