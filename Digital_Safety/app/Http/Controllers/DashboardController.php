<?php

namespace App\Http\Controllers;
use App\Models\Incident;
use App\Models\Emergency;
use App\Models\Risk;
use App\Models\Recommendation;
use App\Models\Analysis;
use App\Models\Task;

use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
public function index()
{
    return view('dashboard.index', [
        'analysesCount' => Analysis::count(),
        'criticalIncidents' => Incident::where('severite', 'Critique')->count(),

        'pendingTasks' => Task::where('status', '!=', 'Completed')->count(),
        'recommendations' => Recommendation::count(),
        'overdueTasks' => Task::whereDate('due_date', '<', now())->where('status', '!=', 'Completed')->count(),
        'alerts' => Task::whereDate('due_date', '<', now())->where('status', '!=', 'Completed')->get(),


    ]);

}
public function exportPDF()
{
    $analysesCount = \App\Models\Analysis::count();
    $criticalIncidents = \App\Models\Incident::where('is_critical', true)->count();
    $pendingTasks = \App\Models\Task::where('status', '!=', 'Completed')->count();
    $recommendations = \App\Models\Recommendation::count();
    $overdueTasks = \App\Models\Task::whereDate('due_date', '<', now())->where('status', '!=', 'Completed')->count();
    $alerts = \App\Models\Task::whereDate('due_date', '<', now())->where('status', '!=', 'Completed')->get();

    $pdf = PDF::loadView('dashboard.pdf', compact(
        'analysesCount',
        'criticalIncidents',
        'pendingTasks',
        'recommendations',
        'overdueTasks',
        'alerts'
    ));

    return $pdf->download('rapport-dashboard-HSE.pdf');
}



}
