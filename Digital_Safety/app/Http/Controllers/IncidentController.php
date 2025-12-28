<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Projet;
use Illuminate\Http\Request;
use App\Models\Site;
use App\Models\Intervention;
use App\Models\Emergency;
use App\Models\Analysis;
use App\Models\Recommendation;
use App\Models\User;


class IncidentController extends Controller
{



    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
{
    $incidents = Incident::all();
    $projets = Projet::all();
    $interventions = Intervention::latest()->get();
    $emergencies = Emergency::all();
    $sites = Site::all();
    $users = User::all();
    $analyses = Analysis::latest()->get();
    $recommendations = Recommendation::latest()->get();

    if ($request->wantsJson()) {
        return response()->json([
            'incidents' => $incidents,
            'projets' => $projets,
            'sites' => $sites,
            'interventions' => $interventions,
            'emergencies' => $emergencies,
        ]);
    }

    return view('incidents.index', compact('incidents', 'projets', 'interventions', 'emergencies', 'sites', 'users', 'analyses', 'recommendations'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $projets = Projet::all();
        $sites = Site::all();

        if ($request->wantsJson()) {
            return response()->json([
                'projets' => $projets,
                'sites' => $sites,
            ]);
        }

        return view('incidents.create', compact('projets', 'sites'));
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $validatedData = $request->validate([
    //         'lib' => 'required',
    //         'description' => 'required',
    //         'projet_id' => 'required',
    //     ]);

    //     Incident::create($validatedData);

    //     if ($request->wantsJson()) {
    //         return response()->json(['success' => 'Incident added successfully']);
    //     }

    //     return redirect()->route('incidents.index')->with('success', 'Incident added successfully');
    // }



    public function store(Request $request)
{
    // $request->validate([
    //     'type_incendie' => 'required',
    //     'categorie' => 'required',
    //     'date_heure' => 'required|date',
    //     'repondre_par' => 'required|string',
    //     'description' => 'required|string',
    //     'action_prealable' => 'nullable|string',
    //     'criticite' => 'nullable|string',
    //     'duree' => 'nullable|string',
    //     'severite' => 'nullable|string',
    // ]);

    // Incident::create($request->all());
    $request->validate([
    'type_incendie' => 'required',
    'categorie' => 'required',
    'date_heure' => 'required|date',
    'repondre_par' => 'required|string',
    'description' => 'required|string',
    'action_prealable' => 'nullable|string',
    'criticite' => 'nullable|string',
    'duree' => 'nullable|string',
    'severite' => 'nullable|string',
    'site_id' => 'required|exists:sites,id'
]);

Incident::create($request->all());


    return redirect()->route('incidents.index')->with('success', 'Incident ajouté avec succès.');
}


    /**
     * Display the specified resource.
     */
    public function show(Request $request, Incident $incident)
    {
        $projets = Projet::all();

        if ($request->wantsJson()) {
            return response()->json([
                'incident' => $incident,
                'projets' => $projets,
            ]);
        }

        return view('incidents.show', compact('incident', 'projets'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Incident $incident)
    {
        $projets = Projet::all();
        $sites = Site::all();

        if ($request->wantsJson()) {
            return response()->json([
                'incident' => $incident,
                'projets' => $projets,
                'sites' => $sites,
            ]);
        }

        return view('incidents.edit', compact('incident', 'projets', 'sites'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Incident $incident)
    {
        // dd($request->all());
        // $validatedData = $request->validate([
        //     'lib' => 'required',
        //     'description' => 'required',
        //     'projet_id' => 'required',
        // ]);

        $incident->update($request->all());

        if ($request->wantsJson()) {
            return response()->json(['success' => 'Incident updated successfully']);
        }

        return redirect()->route('incidents.index')->with('success', 'Incident updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Incident $incident)
    {
        $incident->delete();



        return redirect()->route('incidents.index')
            ->with('success', 'projet UPDATE  succ');
    }
}
