<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Notifications\TaskAssigned;
use App\Models\Task;
use App\Models\Site;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = Task::with(['site', 'project', 'user'])->get();

        $selectedTask = $request->has('selected')
            ? Task::with(['site', 'project', 'user'])->find($request->selected)
            : null;

        $sites = Site::all();
        $projets = Projet::all();
        $users = User::all();

        return view('tasks.index', compact('tasks', 'selectedTask', 'sites', 'projets', 'users'));
    }








    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'site_id' => 'required|exists:sites,id',
            'start_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
            'user_id' => 'nullable|exists:users,id', // responsable principal
            'status' => 'nullable|in:To do,In Progress,Completed',
            'observations' => 'nullable|string',
            'attachment' => 'nullable|file|max:2048',
            'user_ids' => 'nullable|array', // utilisateurs assignés
            'user_ids.*' => 'exists:users,id',
            'projet_id' => 'required|exists:projets,id',

        ]);







        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('attachments', 'public');
        }

        $task = Task::create($validated);

        // Associer l’utilisateur principal (user_id) s’il est fourni
       if ($request->filled('user_id')) {
    $task->update(['user_id' => $request->user_id]);
}
$user = User::find($request->user_id);
if ($user) {
    $user->notify(new TaskAssigned($task));
}


        // Associer les utilisateurs multiples à cette tâche via la table pivot user_list_tasks
        if ($request->has('user_ids')) {
            $userIds = $request->input('user_ids');

            $pivotData = [];
            foreach ($userIds as $uid) {
                $pivotData[$uid] = ['progress' => 0]; // Par défaut : 0%
            }

            $task->assignedUsers()->attach($pivotData);
        }

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }


public function updateStatus(Request $request, Task $task)
{
    $statusCycle = [
        'To do' => 'In Progress',
        'In Progress' => 'Completed',
        'Completed' => 'Completed',
    ];

    $project = $task->project()->with('emergency')->first();

    // Met à jour le statut de la tâche
    $task->status = $statusCycle[$task->status] ?? 'To do';
    $task->save();

    // Récupérer le projet lié à la tâche
    $project = $task->project;

    if ($project && $project->emergency) {
        $emergency = $project->emergency;

        // Calcul du pourcentage de progression des tâches du projet
        $tasks = $project->tasks;
        $completedTasks = $tasks->where('status', 'Completed')->count();
        $totalTasks = $tasks->count();

        $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

        // Mise à jour du statut de l'urgence selon la progression
        $emergency->status = $progress === 100 ? 'Resolved' : 'Ongoing';
        $emergency->save();
    }

    return redirect()->route('tasks.index')->with('success', 'Statut mis à jour avec succès.');
}


















    public function create()
{
    $projects = Projet::all();
    $sites = Site::all(); // si tu as besoin aussi
    $users = User::all(); // si tu assignes un utilisateur

    return view('tasks.create', compact('projects', 'sites', 'users'));
}

}
