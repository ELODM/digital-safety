<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Analysis;
use App\Models\Emergency;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AnalysisController extends Controller
{
    public function create($emergencyId)
    {
        $emergency = Emergency::findOrFail($emergencyId);
        return view('analyses.create', compact('emergency'));
    }






//     public function store(Request $request)
// {
//     // 1. Validation
//     $validated = $request->validate([
//         'emergency_id' => 'required|exists:emergencies,id',
//         'methodology' => 'nullable|string|max:255',
//         'immediate_cause' => 'required|string',
//         'root_cause' => 'required|string',
//         'impact' => 'nullable|string',
//         'recommendation_summary' => 'nullable|string',
//         'analyzed_at' => 'nullable|date',
//         'file' => 'nullable|file|max:2048',
//         'contributors' => 'nullable|array',
//     ]);

//     // 2. Upload du fichier
//     $filePath = null;
//     if ($request->hasFile('file')) {
//         $filePath = $request->file('file')->store('analyses', 'public');
//     }

//     // 3. Création de l'analyse
//     $analysis = \App\Models\Analysis::create([
//         'emergency_id' => $validated['emergency_id'],
//         'user_id' => auth()->id(), // ou un user admin
//         'methodology' => $validated['methodology'],
//         'immediate_cause' => $validated['immediate_cause'],
//         'root_cause' => $validated['root_cause'],
//         'impact' => $validated['impact'],
//         'recommendation_summary' => $validated['recommendation_summary'],
//         'analyzed_at' => $validated['analyzed_at'],
//         'file' => $filePath,
//     ]);

//     // ✅ 4. Ajouter les contributeurs dans la table pivot
//     if ($request->has('contributors')) {
//         foreach ($request->input('contributors') as $userId => $data) {
//             if (isset($data['selected'])) {
//                 $analysis->contributors()->attach($userId, [
//                     'role' => $data['role'] ?? '',
//                     'contribution_summary' => $data['summary'] ?? '',
//                 ]);
//             }
//         }
//     }

//     return back()->with('success', 'Analyse enregistrée avec succès.');
// }





public function store(Request $request)
{
    $request->validate([
        'emergency_id' => 'required|exists:emergencies,id',
        'methodology' => 'nullable|string',
        'immediate_cause' => 'required|string',
        'root_cause' => 'required|string',
        'impact' => 'nullable|string',
        'recommendation_summary' => 'nullable|string',
        'analyzed_at' => 'nullable|date',
        'file' => 'nullable|file|max:2048',
    ]);

    // Upload du fichier
    $filePath = null;
    if ($request->hasFile('file')) {
        $filePath = $request->file('file')->store('analyses', 'public');
    }

    // Création de l’analyse
    $analysis = Analysis::create([
        'emergency_id' => $request->emergency_id,
        'methodology' => $request->methodology,
        'immediate_cause' => $request->immediate_cause,
        'root_cause' => $request->root_cause,
        'impact' => $request->impact,
        'user_id' => auth()->id(),

        'recommendation_summary' => $request->recommendation_summary,
        'analyzed_at' => $request->analyzed_at,
        'file' => $filePath,
    ]);

    // ✅ Ajout des contributeurs
    if ($request->has('contributors')) {
        foreach ($request->contributors as $userId => $contrib) {
            if (isset($contrib['selected'])) {
                $analysis->contributors()->attach($userId, [
                    'role' => $contrib['role'] ?? null,
                    'contribution_summary' => $contrib['summary'] ?? null,
                ]);
            }
        }
    }

    return redirect()->back()->with('success', 'Analyse enregistrée avec contributeurs.');
}

















    public function show($id)
{
    $emergency = Emergency::findOrFail($id);
    $analyses = Analysis::with('contributors')->where('emergency_id', $emergency->id)->get();

    return view('analyses.show', compact('analyses', 'emergency'));
}


    public function indexByEmergency($emergencyId)
{
    $emergency = Emergency::with('analyses.contributors')->findOrFail($emergencyId);
    $analyses = $emergency->analyses()->latest()->get();

    return view('emergencies.partials.analysis', compact('emergency', 'analyses'));
}

public function validateAnalysis(Analysis $analysis)
{
    $analysis->update(['validated' => true]);

    return back()->with('success', 'Analyse validée avec succès.');
}



}
