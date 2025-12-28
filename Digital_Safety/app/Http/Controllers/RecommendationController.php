<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recommendation;
use App\Models\Analysis;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RecommendationController extends Controller
{
    /**
     * Affiche le formulaire d'ajout d'une recommandation.
     */
    public function create($analysisId)
    {
        $analysis = Analysis::findOrFail($analysisId);
        $users = User::all();

        return view('emergencies.partials.recommendation', compact('analysis', 'users'));
    }

    /**
     * Enregistre une nouvelle recommandation.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'analysis_id' => 'required|exists:analyses,id',
            'description' => 'required|string',
            'priority' => 'required|in:Basse,Moyenne,Élevée',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'file' => 'nullable|file|max:2048',
        ]);

        // Gestion du fichier
        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('recommendations', 'public');
        }

        // Enregistrement de la recommandation
        Recommendation::create([
            'analysis_id' => $validated['analysis_id'],
            'proposed_by' => Auth::id(),
            'assigned_to' => $validated['assigned_to'] ?? null,
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => 'Non traitée',
            'due_date' => $validated['due_date'] ?? null,
            'file' => $filePath,
        ]);

        return back()->with('success', 'Recommandation ajoutée avec succès.');
    }

    /**
     * Met à jour le statut d'une recommandation (ex. En cours, Appliquée).
     */
    public function updateStatus(Request $request, Recommendation $recommendation)
    {
        $request->validate([
            'status' => 'required|in:Non traitée,En cours,Appliquée',
        ]);

        $recommendation->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Statut mis à jour.');
    }
}
