<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Emergency;
use App\Models\Analysis;

use App\Models\TaskProgressHistory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use PDF;
use App\Models\Projet;
use App\Models\Task;
use App\Models\User;


class EmergencyController extends Controller
{



public function index()
{
    $emergencies = Emergency::with([
        'projet.tasks.user',
        'projet.tasks.histories.task.user',
        'interventions.user',
        'interventions.task',
    ])->get();



    $projects = Projet::all();
    $tasks = Task::all();
    $users = User::all();

    // Sélectionner la première urgence pour l’analyse
    $firstEmergency = $emergencies->first();
 $analyses = $firstEmergency
    ? Analysis::with('contributors')->where('emergency_id', $firstEmergency->id)->get()
    : collect();
    // Charger les analyses de cette urgence si elle existe
    $analyses = $firstEmergency
        ? Analysis::where('emergency_id', $firstEmergency->id)->get()
        : collect();

    $emergenciesFormatted = $emergencies->map(function ($em) {
        $histories = collect();

        if ($em->projet) {
            foreach ($em->projet->tasks as $task) {
                $firstUser = $task->assignedUsers->first(); // ✅ conservé

                if ($task->histories->isEmpty()) {
                    $histories->push([
                        'date' => \Carbon\Carbon::parse($task->created_at)->format('d/m/Y'),
                        'time' => \Carbon\Carbon::parse($task->created_at)->format('H:i'),
                        'user' => $firstUser->name ?? 'Inconnu',
                        'role' => $firstUser->role ?? 'N/A',
                        'comment' => 'Tâche déclarée, en attente de démarrage',
                        'avatar' => null,
                        'status' => 'To Do',
                        'task' => $task->title ?? 'Étape inconnue',
                        'due_date' => $task->due_date ?? null,
                    ]);
                } else {
                    foreach ($task->histories as $h) {
                        $histories->push([
                            'date' => \Carbon\Carbon::parse($h->updated_at)->format('d/m/Y'),
                            'time' => \Carbon\Carbon::parse($h->updated_at)->format('H:i'),
                            'user' => $firstUser->name ?? 'Inconnu',
                            'role' => $firstUser->role ?? 'N/A',
                            'comment' => $h->comment ?? '',
                            'avatar' => $h->user->avatar_url ?? asset('default-avatar.png'),
                            'status' => $h->status,
                            'task' => optional($h->task)->title ?? 'Étape inconnue',
                            'due_date' => $task->due_date ?? null,
                        ]);
                    }
                }
            }
        }

        return [
            'id' => $em->id,
            'type' => $em->type,
            'site' => $em->site,
            'severity' => $em->severity,
            'reported_by' => $em->reported_by,
            'date' => \Carbon\Carbon::parse($em->date_time)->format('d/m/Y'),
            'time' => \Carbon\Carbon::parse($em->date_time)->format('H:i'),
            'histories' => $histories,
            'interventions' => $em->interventions,
        ];
    });

    return view('emergencies.index', [
        'emergencies' => $emergencies,
        'emergenciesFormatted' => $emergenciesFormatted,
        'projects' => $projects,
        'tasks' => $tasks,
        'users' => $users,
        'analyses' => $analyses, // ✅ ajouté pour affichage des analyses
    ]);
}


    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'site' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'date_time' => 'required|date',
            'reported_by' => 'required|string|max:255',
            'severity' => 'required|string',
            'description' => 'nullable|string',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,docx,txt|max:2048',
            'preliminary_actions' => 'nullable|array',
            'preliminary_actions.*' => 'string',
        ]);

        $attachmentPaths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $attachmentPaths[] = $file->store('emergency_attachments', 'public');
            }
        }

        Emergency::create([
            'type' => $validated['type'],
            'site' => $validated['site'],
            'location' => $validated['location'] ?? null,
            'date_time' => $validated['date_time'],
            'reported_by' => $validated['reported_by'],
            'severity' => $validated['severity'],
            'description' => $validated['description'] ?? null,
            'preliminary_actions' => json_encode($validated['preliminary_actions'] ?? []),
            'attachments' => json_encode($attachmentPaths),
        ]);

        return redirect()->route('emergencies.index')->with('success', 'Urgence enregistrée.');
    }

    public function exportPDF()
    {
        $emergencies = Emergency::all();
        $pdf = PDF::loadView('emergencies.pdf', compact('emergencies'));
        return $pdf->download('rapport_urgences.pdf');
    }

    public function followUp($id)
    {
        $emergency = Emergency::with('projetAssocie.tasks.histories.task.user')->findOrFail($id);

        $histories = collect();

        if ($emergency->projetAssocie) {
            foreach ($emergency->projetAssocie->tasks as $task) {
                foreach ($task->histories as $history) {
                    $histories->push([
                        'user' => optional($history->user)->name ?? 'Inconnu',
                        'role' => optional($history->user)->role ?? 'Non défini',
                        'comment' => $history->comment,
                        'time' => $history->updated_at->format('H:i'),
                        'date' => $history->updated_at->format('d-m-Y'),
                    ]);
                }
            }
        }

        return view('emergencies.partials.followup', [
            'emergency' => $emergency,
            'histories' => $histories,
        ]);
    }
public function show($id)
{
    $emergency = Emergency::with('interventions', 'analyses')->findOrFail($id);

    return view('emergencies.Analysis', compact('emergency'));
}

}
