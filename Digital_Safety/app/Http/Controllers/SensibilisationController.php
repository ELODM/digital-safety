<?php

namespace App\Http\Controllers;

use App\Models\Sensibilisation;
use Illuminate\Http\Request;

class SensibilisationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sensibilisations = Sensibilisation::all();

        if (request()->wantsJson()) {
            return response()->json(['sensibilisations' => $sensibilisations]);
        }

        return view('sensibilisations.index', compact('sensibilisations'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('sensibilisations.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
//   public function store(Request $request)
// {
//     // 1. Validation des champs
//     $validatedData = $request->validate([
//         'titre' => 'required|string',
//         'description' => 'required|string',
//         'type_contenu' => 'required|string',
//         'categorie' => 'required|string',
//         'roles' => 'required|array', // ✅ important car multiple checkbox
//         'fichier' => 'nullable|file',
//         'norme_iso' => 'nullable|string',
//     ]);

//     // 2. Gestion du fichier uploadé s’il existe
//     // if ($request->hasFile('fichier')) {
//     //     $fichierPath = $request->file('fichier')->store('sensibilisations', 'public');
//     //     $validatedData['fichier'] = $fichierPath;
//     // }
//     if ($request->hasFile('fichier')) {
//     $path = $request->file('fichier')->store('sensibilisations', 'public');
//     $sensibilisation->fichier = $path;
// }


//     // 3. Conversion des rôles ciblés (format JSON pour plus de souplesse)
//     $validatedData['roles'] = json_encode($request->roles);

//     // 4. Création en base
//     Sensibilisation::create($validatedData);

//     // 5. Redirection avec succès
//     return redirect()->route('sensibilisations.index')->with('success', 'Sensibilisation ajoutée avec succès.');
// }







public function store(Request $request)
{
    $validatedData = $request->validate([
        'titre' => 'required|string',
        'description' => 'nullable|string',
        'categorie' => 'nullable|string',
        'type' => 'required|in:video,document',
        'roles' => 'nullable|array',
        'fichier' => 'nullable|file',
        'norme_iso' => 'nullable|string',
    ]);

    // Création d’une nouvelle instance
    $sensibilisation = new Sensibilisation();

    // Affectation des données
    $sensibilisation->titre = $validatedData['titre'];
    $sensibilisation->description = $validatedData['description'] ?? '';
    $sensibilisation->categorie = $validatedData['categorie'] ?? '';
    $sensibilisation->type = $validatedData['type'];
    $sensibilisation->roles = json_encode($validatedData['roles'] ?? []);
    $sensibilisation->norme_iso = $validatedData['norme_iso'] ?? '';

    // Gestion du fichier
    if ($request->hasFile('fichier')) {
        $path = $request->file('fichier')->store('sensibilisations', 'public');
        $sensibilisation->fichier = $path;
    }

    // Enregistrement
    $sensibilisation->save();

    return redirect()->route('sensibilisations.index')->with('success', 'Sensibilisation ajoutée avec succès.');
}












    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Sensibilisation  $sensibilisation
     * @return \Illuminate\Http\Response
     */
    public function show(Sensibilisation $sensibilisation)
    {
        if (request()->wantsJson()) {
            return response()->json(compact('sensibilisation'));
        }

        return view('sensibilisations.show', compact('sensibilisation'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Sensibilisation  $sensibilisation
     * @return \Illuminate\Http\Response
     */
    public function edit(Sensibilisation $sensibilisation)
    {
        return view('sensibilisations.edit', compact('sensibilisation'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Sensibilisation  $sensibilisation
     * @return \Illuminate\Http\Response
     */
    // public function update(Request $request, Sensibilisation $sensibilisation)
    // {
    //     $validatedData = $request->validate([
    //         'titre' => 'required',
    //         'description' => 'required',
    //     ]);

    //     $sensibilisation->update($validatedData);

    //     if ($request->wantsJson()) {
    //         return response()->json(['success' => 'Sensibilisation updated successfully']);
    //     }

    //     return redirect()->route('sensibilisations.index')->with('success', 'Sensibilisation updated successfully');
    // }
    public function update(Request $request, Sensibilisation $sensibilisation)
{
    $validated = $request->validate([
        'titre' => 'required|string|max:255',
        'description' => 'nullable|string',
        'type' => 'nullable|string',
        'date' => 'nullable|date',
        'document' => 'nullable|file|max:2048',
    ]);

    if ($request->hasFile('document')) {
        $validated['document'] = $request->file('document')->store('sensibilisations', 'public');
    }

    $sensibilisation->update($validated);

    return redirect()->route('sensibilisations.index')->with('success', 'Sensibilisation modifiée avec succès.');
}


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Sensibilisation  $sensibilisation
     * @return \Illuminate\Http\Response
     */
    public function destroy(Sensibilisation $sensibilisation)
    {
        $sensibilisation->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => 'INFOS deleted successfully']);
        }

        return redirect()->route('sensibilisations.index')
            ->with('success', 'Sites deleted successfully');
    }
}
