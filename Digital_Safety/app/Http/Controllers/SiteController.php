<?php

namespace App\Http\Controllers;
use App\Models\Projet;
use App\Models\Site;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    
public function index(Request $request)
{
    $sites = Site::with('responsible', 'incidents', 'documents')->get();

    $selectedSite = null;
    if ($request->has('selected')) {
        $selectedSite = Site::with('responsible', 'incidents', 'documents')->find($request->selected);
    }

    return view('sites.index', compact('sites', 'selectedSite'));
}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('sites.create');
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validation logic

        $input = $request->all();
        Site::create($input);

        // Check if the request wants JSON response
        if (request()->wantsJson()) {
            return response()->json(['message' => 'Sites added successfully']);
        }

        return redirect()->route('sites.index')
            ->with('success', 'Sites added successfully');
            if ($request->hasFile('document')) {
                $file = $request->file('document');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/documents', $filename);
                $input['document'] = $filename;
            }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Site  $site
     * @return \Illuminate\Http\Response
     */
    public function show(Site $site)
    {
        // Check if the request wants JSON response
        if (request()->wantsJson()) {
            return response()->json($site);
        }

        return view('sites.show', compact('site'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Site  $site
     * @return \Illuminate\Http\Response
     */
   
    public function edit(Site $site)
{
    $responsibles = \App\Models\User::all(); // ou Responsible::all() selon ton modèle
    return view('sites.edit', compact('site', 'responsibles'));
}


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Site  $site
     * @return \Illuminate\Http\Response
     */
   

    public function update(Request $request, Site $site)
{
    // Récupérer le nom du responsable depuis le champ de formulaire
    $responsibleName = $request->input('responsible_id');

    // Trouver l'utilisateur correspondant par son nom
    $user = \App\Models\User::where('name', $responsibleName)->first();

    // Vérifier si l'utilisateur existe
    if (!$user) {
        return redirect()->back()->withErrors(['responsible_id' => 'Le responsable indiqué n\'existe pas.']);
    }

    // Remplacer le nom par l'ID dans les données à enregistrer
    $data = $request->all();
    $data['responsible_id'] = $user->id;

    // Mettre à jour le site
    $site->update($data);

    return redirect()->route('sites.index')->with('success', 'Site mis à jour avec succès.');
}


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Site  $site
     * @return \Illuminate\Http\Response
     */
    public function destroy(Site $site)
    {
        $site->delete();

        // Check if the request wants JSON response
        if (request()->wantsJson()) {
            return response()->json(['message' => 'Sites deleted successfully']);
        }

        return redirect()->route('sites.index')
            ->with('success', 'Sites deleted successfully');
    }

public function dashboard()
{
    return view('sites.dashboard');
}

}
