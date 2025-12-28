<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport HSE</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .title { font-size: 18px; font-weight: bold; text-align: center; margin-bottom: 20px; }
        .section { margin-bottom: 20px; }
        .indicators { display: flex; justify-content: space-between; }
        .card { border: 1px solid #ccc; padding: 10px; width: 30%; }
        .alert { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="title">🧾 Rapport Tableau de Bord HSE</div>

    <div class="section indicators">
        <div class="card">📋 Analyses réalisées : <strong>{{ $analysesCount }}</strong></div>
        <div class="card">🚨 Incidents critiques : <strong>{{ $criticalIncidents }}</strong></div>
        <div class="card">⏳ Tâches en attente : <strong>{{ $pendingTasks }}</strong></div>
    </div>

    <div class="section indicators">
        <div class="card">✅ Recommandations : <strong>{{ $recommendations }}</strong></div>
        <div class="card">⚠️ Tâches en retard : <strong>{{ $overdueTasks }}</strong></div>
    </div>

    @if($alerts->count())
    <div class="section">
        <div class="alert">⚠️ {{ $alerts->count() }} tâches critiques non résolues !</div>
        <ul>
            @foreach($alerts as $task)
                <li>{{ $task->title }} (Échéance : {{ \Carbon\Carbon::parse($task->due_date)->format('d/m/Y') }})</li>
            @endforeach
        </ul>
    </div>
    @endif
</body>
</html>
