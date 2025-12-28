@extends('dashboard.layout')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord HSE')

@section('content')
<div class="space-y-6">
    {{-- Alert Banner --}}
    @if($alerts->count())
        <x-alert variant="danger" title="Alertes critiques" dismissible>
            <span class="font-semibold">{{ $alerts->count() }} tâche(s) critique(s)</span> nécessite(nt) votre attention immédiate.
        </x-alert>
    @endif

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        {{-- Analyses --}}
        <div class="stat-card group hover:shadow-elevated transition-all duration-300">
            <div class="stat-card-icon bg-info-100 dark:bg-info-900/30">
                <x-icon name="chart-bar" class="w-6 h-6 text-info-600 dark:text-info-400" />
            </div>
            <div class="stat-card-content">
                <p class="stat-card-label">Analyses réalisées</p>
                <p class="stat-card-value text-info-600 dark:text-info-400">{{ $analysesCount }}</p>
            </div>
        </div>

        {{-- Critical Incidents --}}
        <div class="stat-card group hover:shadow-elevated transition-all duration-300">
            <div class="stat-card-icon bg-danger-100 dark:bg-danger-900/30">
                <x-icon name="bolt" class="w-6 h-6 text-danger-600 dark:text-danger-400" />
            </div>
            <div class="stat-card-content">
                <p class="stat-card-label">Incidents critiques</p>
                <p class="stat-card-value text-danger-600 dark:text-danger-400">{{ $criticalIncidents }}</p>
            </div>
        </div>

        {{-- Pending Tasks --}}
        <div class="stat-card group hover:shadow-elevated transition-all duration-300">
            <div class="stat-card-icon bg-warning-100 dark:bg-warning-900/30">
                <x-icon name="clock" class="w-6 h-6 text-warning-600 dark:text-warning-400" />
            </div>
            <div class="stat-card-content">
                <p class="stat-card-label">Tâches en attente</p>
                <p class="stat-card-value text-warning-600 dark:text-warning-400">{{ $pendingTasks }}</p>
            </div>
        </div>

        {{-- Recommendations --}}
        <div class="stat-card group hover:shadow-elevated transition-all duration-300">
            <div class="stat-card-icon bg-primary-100 dark:bg-primary-900/30">
                <x-icon name="check-circle" class="w-6 h-6 text-primary-600 dark:text-primary-400" />
            </div>
            <div class="stat-card-content">
                <p class="stat-card-label">Recommandations</p>
                <p class="stat-card-value text-primary-600 dark:text-primary-400">{{ $recommendations }}</p>
            </div>
        </div>

        {{-- Overdue Tasks --}}
        <div class="stat-card group hover:shadow-elevated transition-all duration-300">
            <div class="stat-card-icon bg-orange-100 dark:bg-orange-900/30">
                <x-icon name="exclamation-triangle" class="w-6 h-6 text-orange-600 dark:text-orange-400" />
            </div>
            <div class="stat-card-content">
                <p class="stat-card-label">Tâches en retard</p>
                <p class="stat-card-value text-orange-600 dark:text-orange-400">{{ $overdueTasks }}</p>
            </div>
        </div>
    </div>

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Chart Section --}}
        <div class="lg:col-span-2">
            <x-card title="Visualisation des indicateurs" subtitle="Aperçu des métriques HSE">
                <canvas id="mainChart" class="w-full" style="height: 300px;"></canvas>
            </x-card>
        </div>

        {{-- Alerts Panel --}}
        <div>
            <x-card title="Alertes à traiter" subtitle="Tâches critiques en attente">
                @if($alerts->count())
                    <div class="space-y-3">
                        @foreach($alerts->take(5) as $alert)
                            <div class="flex items-start gap-3 p-3 bg-danger-50 dark:bg-danger-900/20 rounded-lg border border-danger-200 dark:border-danger-800">
                                <div class="w-8 h-8 bg-danger-100 dark:bg-danger-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <x-icon name="bell" class="w-4 h-4 text-danger-600 dark:text-danger-400" />
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-secondary-900 dark:text-white truncate">
                                        {{ $alert->title }}
                                    </p>
                                    <p class="text-xs text-danger-600 dark:text-danger-400 mt-0.5">
                                        Échéance : {{ \Carbon\Carbon::parse($alert->due_date)->format('d/m/Y') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                        
                        @if($alerts->count() > 5)
                            <a href="{{ route('tasks.index') }}" class="block text-center text-sm text-primary-600 hover:text-primary-700 font-medium pt-2">
                                Voir toutes les alertes ({{ $alerts->count() }})
                            </a>
                        @endif
                    </div>
                @else
                    <div class="text-center py-8">
                        <div class="w-12 h-12 bg-primary-100 dark:bg-primary-900/30 rounded-full flex items-center justify-center mx-auto mb-3">
                            <x-icon name="check-circle" class="w-6 h-6 text-primary-600 dark:text-primary-400" />
                        </div>
                        <p class="text-sm font-medium text-secondary-900 dark:text-white">Aucune alerte</p>
                        <p class="text-xs text-secondary-500 dark:text-secondary-400 mt-1">Toutes les tâches sont à jour</p>
                    </div>
                @endif
            </x-card>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('dashboard.export') }}" class="btn btn-primary">
            <x-icon name="download" class="w-4 h-4" />
            Exporter en PDF
        </a>
        <a href="{{ route('incidents.create') }}" class="btn btn-secondary">
            <x-icon name="plus" class="w-4 h-4" />
            Déclarer un incident
        </a>
        <a href="{{ route('risks.create') }}" class="btn btn-secondary">
            <x-icon name="shield-exclamation" class="w-4 h-4" />
            Signaler un risque
        </a>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('mainChart').getContext('2d');
        
        // Detect dark mode
        const isDarkMode = document.documentElement.classList.contains('dark');
        const textColor = isDarkMode ? '#94a3b8' : '#64748b';
        const gridColor = isDarkMode ? '#334155' : '#e2e8f0';
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Analyses', 'Incidents critiques', 'Tâches en attente', 'Tâches en retard'],
                datasets: [{
                    label: 'Indicateurs HSE',
                    data: [{{ $analysesCount }}, {{ $criticalIncidents }}, {{ $pendingTasks }}, {{ $overdueTasks }}],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',  // Blue
                        'rgba(239, 68, 68, 0.8)',   // Red
                        'rgba(245, 158, 11, 0.8)',  // Yellow
                        'rgba(249, 115, 22, 0.8)'   // Orange
                    ],
                    borderColor: [
                        'rgb(59, 130, 246)',
                        'rgb(239, 68, 68)',
                        'rgb(245, 158, 11)',
                        'rgb(249, 115, 22)'
                    ],
                    borderWidth: 1,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: isDarkMode ? '#1e293b' : '#ffffff',
                        titleColor: isDarkMode ? '#f1f5f9' : '#1e293b',
                        bodyColor: isDarkMode ? '#94a3b8' : '#64748b',
                        borderColor: isDarkMode ? '#334155' : '#e2e8f0',
                        borderWidth: 1,
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: true,
                        boxPadding: 4
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            color: textColor,
                            font: {
                                family: "'Plus Jakarta Sans', sans-serif"
                            }
                        },
                        grid: {
                            color: gridColor,
                            drawBorder: false
                        }
                    },
                    x: {
                        ticks: {
                            color: textColor,
                            font: {
                                family: "'Plus Jakarta Sans', sans-serif"
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection
