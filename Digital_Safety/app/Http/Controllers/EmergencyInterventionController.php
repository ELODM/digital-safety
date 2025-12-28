<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Intervention;
use App\Models\Emergency;
use App\Models\Projet;
use App\Models\Task;
use App\Models\User;

class  EmergencyInterventionController  extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'emergency_id' => 'required|exists:emergencies,id',
            'project_id' => 'nullable|exists:projets,id',
            'task_id' => 'nullable|exists:tasks,id',
            'user_id' => 'nullable|exists:users,id',
            'started_at' => 'nullable|date',
            'ended_at' => 'nullable|date|after_or_equal:started_at',
            'description' => 'nullable|string',
            'observations' => 'nullable|string',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,mp4|max:20480' // max 20MB
        ]);

        if ($request->hasFile('file')) {
            $validated['file'] = $request->file('file')->store('intervention_files', 'public');
        }

        Intervention::create($validated);

        return redirect()->back()->with('success', 'Intervention enregistrée avec succès.');
    }

    public function showByEmergency($emergency_id)
    {
        $emergency = Emergency::with('interventions')->findOrFail($emergency_id);
        return view('interventions.index', compact('emergency'));
    }
    public function interventions()
{
    return $this->hasMany(Intervention::class);
}

public function create($emergency_id)
{
    $emergency = Emergency::findOrFail($emergency_id);
    $projects = Projet::all();
    $tasks = Task::all();
    $users = User::all();

    return view('emergencies.partials.intervention', compact('emergency', 'projects', 'tasks', 'users'));
}



}
