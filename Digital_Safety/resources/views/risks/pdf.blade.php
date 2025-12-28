<!DOCTYPE html>
<html>

<head>
	<title>Risk PDF Template</title>
	<style>
		table {
			border-collapse: collapse;
			width: 100%;
		}

		table,
		th,
		td {
			border: 1px solid black;
		}

		th {
			background-color: #337ab7;
			color: white;
		}

		th,
		td {
			padding: 8px;
			text-align: left;
		}

		h1 {
			color: #337ab7;
		}

		.container {
			text-align: center;
		}

		.signature-container {
			text-align: right;
		}
	</style>
</head>

<!-- <body>
	<div class="container">
		<h1>Risk Report</h1>
		{{-- <img src="1.png" /> --}}
	</div>
	<table>
		<thead>
			<tr>
				<th>#Num</th>
				<th>Lib</th>
				<th>Description</th>
				<th>Projet</th>
			</tr>
		</thead>
		<tbody>
			@foreach ($risks as $i=>$item)
			<tr>
				<td>{{ $i+1 }}</td>
				<td>{{ $item->lib }}</td>
				<td>{{ $item->description }}</td>
				<td>{{ $item->projet_name }}</td>
			</tr>
			@endforeach
		</tbody>
	</table>
	<p>
		Lieu : SAFI <br>
		Date: {{ date('Y-m-d') }}<br>
		Heure: {{ date('H:i:s') }}
	</p>
	<div class="signature-container">
		<h4>Signature</h4>
	</div>
</body> -->
<body>
    <h2>Rapport des Risques - {{ $date }}</h2>
    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Gravité</th>
                <th>Probabilité</th>
                <th>Criticité</th>
                <th>Déclaré par</th>
                <th>Profil</th>
                <th>Heure</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($risks as $risk)
                @php
                    $score = $risk->gravity_index * $risk->probability_index;
                    $niveau = $score >= 15 ? 'ÉLEVÉE' : ($score >= 6 ? 'Modérée' : 'Faible');
                @endphp
                <tr>
                    <td>{{ $risk->description }}</td>
                    <td>{{ $risk->gravity_index }}</td>
                    <td>{{ $risk->probability_index }}</td>
                    <td>{{ $niveau }}</td>
                    <td>{{ $risk->raised_by }}</td>
                    <td>{{ $risk->profile }}</td>
                    <td>{{ $risk->created_at->format('H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
<!-- <!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rapport des Risques</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h2>Rapport des Risques - {{ $date }}</h2>
    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Gravité</th>
                <th>Probabilité</th>
                <th>Criticité</th>
                <th>Déclaré par</th>
                <th>Profil</th>
                <th>Heure</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($risks as $risk)
                @php
                    $score = $risk->gravity_index * $risk->probability_index;
                    $niveau = $score >= 15 ? 'ÉLEVÉE' : ($score >= 6 ? 'Modérée' : 'Faible');
                @endphp
                <tr>
                    <td>{{ $risk->description }}</td>
                    <td>{{ $risk->gravity_index }}</td>
                    <td>{{ $risk->probability_index }}</td>
                    <td>{{ $niveau }}</td>
                    <td>{{ $risk->raised_by }}</td>
                    <td>{{ $risk->profile }}</td>
                    <td>{{ $risk->created_at->format('H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html> -->
