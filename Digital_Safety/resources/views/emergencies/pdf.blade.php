<h1>Rapport des Urgences</h1>
<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>Type</th>
            <th>Site</th>
            <th>Gravité</th>
            <th>Par</th>
            <th>Date</th>
            <th>Heure</th>
        </tr>
    </thead>
    <tbody>
        @foreach($emergencies as $emergency)
            <tr>
                <td>{{ $emergency->type }}</td>
                <td>{{ $emergency->site }}</td>
                <td>{{ $emergency->severity }}</td>
                <td>{{ $emergency->reported_by }}</td>
                <td>{{ \Carbon\Carbon::parse($emergency->date_time)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($emergency->date_time)->format('H:i') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
