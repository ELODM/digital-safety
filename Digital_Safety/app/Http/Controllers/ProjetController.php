<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use App\Models\Emergency;



class ProjetController extends Controller
{
    /**
     * Affiche tous les projets.
     */
    // public function index()
    // {
    //     $projets = Projet::with(['site', 'responsible'])->get();
    //     $sites = Site::all();
    //     $users = User::all();

    //     return view('projets.index', compact('projets', 'sites', 'users'));
    // }

//     public function index(Request $request)
// {
//     $selected = null;

//     if ($request->has('selected')) {
//         $selected = Projet::with(['site', 'responsible'])->find($request->selected);
//     }

//     $projets = Projet::all();
//     $sites = Site::all();
//     $users = User::all();


//     $projets = Projet::with('emergency')->get();
//     $emergencies = Emergency::orderBy('created_at', 'desc')->get();
//     return view('projets.index', compact('projets', 'sites', 'users', 'selected', 'emergencies'));
// }

public function index(Request $request)
{
    // ✅ Si la requête vient d'une API ou application mobile
    if ($request->wantsJson()) {
        $projets = Projet::select('id', 'title')->get();

        return response()->json([
            'projets' => $projets
        ]);
    }

    // ✅ Sinon, c'est une requête Web classique (interface Laravel)
    $selected = null;

    if ($request->has('selected')) {
        $selected = Projet::with(['site', 'responsible'])->find($request->selected);
    }

    $projets = Projet::with('emergency')->get();
    $sites = Site::all();
    $users = User::all();
    $emergencies = Emergency::orderBy('created_at', 'desc')->get();

    return view('projets.index', compact('projets', 'sites', 'users', 'selected', 'emergencies'));
}







    /**
     * Enregistre un nouveau projet.
     */
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'title' => 'required|string',
    //         'start_date' => 'nullable|date',
    //         'status' => 'required|string',
    //         'description' => 'nullable|string',
    //         'site_id' => 'required|exists:sites,id',
    //         'responsible_id' => 'required|exists:users,id',
    //         'document' => 'nullable|file',
    //         'emergency_id' => $request->input('emergency_id'),

    //     ]);

    //     $documentPath = null;
    //     if ($request->hasFile('document')) {
    //         $documentPath = $request->file('document')->store('documents', 'public');
    //     }

    //     Projet::create([
    //         // 'title' => $request->title,
    //         'title' => $request->input('title'),
    //         'start_date' => $request->start_date,
    //         'status' => $request->status,
    //         'description' => $request->description,
    //         // 'site_id' => $request->site_id,
    //         'site_id' => $request->input('site_id'),
    //         'responsible_id' => $request->responsible_id,
    //         'document' => $documentPath,
    //         // 'emergency_id' => $request->emergency_id,
    //         'emergency_id' => $request->input('emergency_id'),
    //     ]);

    //     return redirect()->route('projets.index')->with('success', 'Projet ajouté avec succès.');
    // }

























// public function store(Request $request)
// {
//    $request->validate([
//     'title' => 'required|string',
//     'start_date' => 'nullable|date',
//     'status' => 'required|string',
//     'description' => 'nullable|string',
//     'site_id' => 'required|exists:sites,id',
//     'responsible_id' => 'nullable|exists:users,id',
//     'document' => 'nullable|file',
//     'emergency_id' => 'nullable|exists:emergencies,id', // <-- important
// ]);


//     // Gestion du document
//     $documentPath = null;
// if ($request->hasFile('document')) {
//     $documentPath = $request->file('document')->store('documents', 'public');
// }


// Projet::create([
//     'title' => $request->input('title'),
//     'start_date' => $request->input('start_date'),
//     'status' => $request->input('status'),
//     'description' => $request->input('description'),
//     'site_id' => $request->input('site_id'),
//     'responsible_id' => $request->input('responsible_id'),
//     'document' => $documentPath,
//     'emergency_id' => $request->input('emergency_id'), // <-- très important
// ]);


//     return redirect()->route('projets.index')->with('success', 'Projet ajouté avec succès.');
// }
























public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string',
        'start_date' => 'nullable|date',
        'status' => 'required|string',
        'description' => 'nullable|string',
        'site_id' => 'required|exists:sites,id',
        'responsible_id' => 'nullable|exists:users,id',
        'document' => 'nullable|file',
        'emergency_id' => 'nullable|exists:emergencies,id',
    ]);

    $documentPath = null;
    if ($request->hasFile('document')) {
        $documentPath = $request->file('document')->store('documents', 'public');
    }

    Projet::create([
        'title' => $request->input('title'),
        'start_date' => $request->input('start_date'),
        'status' => $request->input('status'),
        'description' => $request->input('description'),
        'site_id' => $request->input('site_id'),
        'responsible_id' => $request->input('responsible_id'),
        'document' => $documentPath,
        'emergency_id' => $request->input('emergency_id'), // ✅ très important
    ]);

    return redirect()->route('projets.index')->with('success', 'Projet ajouté avec succès.');
}


































    /**
     * Affiche les détails d’un projet.
     */
    public function show($id)
    {
        $projet = Projet::with(['site', 'responsible'])->findOrFail($id);
        return response()->json($projet);
    }

    /**
     * Télécharge un rapport global fictif.
     */
    public function downloadReport()
    {
        $reportPath = storage_path('app/public/global_report.pdf');
        if (!file_exists($reportPath)) {
            abort(404, 'Le rapport global n’existe pas.');
        }

        return response()->download($reportPath);
    }

    public function showUrgenceAssignment($id)
{
    $projet = Projet::findOrFail($id);
    $availableEmergencies = Emergency::whereNull('projet_id')->get();

    return view('projets.assign-emergencies', compact('projet', 'availableEmergencies'));
}

public function assignEmergencies(Request $request, $id)
{
    $projet = Projet::findOrFail($id);

    Emergency::whereIn('id', $request->input('emergency_ids', []))
             ->update(['projet_id' => $projet->id]);

    return redirect()->route('projets.show', $projet->id)
                     ->with('success', 'Urgences associées au projet avec succès.');
}
public function create()
{
    $emergencies = Emergency::orderBy('created_at', 'desc')->get();
    return view('projets.create', compact('emergencies'));
}

}
