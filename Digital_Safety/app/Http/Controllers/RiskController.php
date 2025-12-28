<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use App\Models\Risk;
use Barryvdh\DomPDF\Facade\Pdf as Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\RiskAlertMail;

class RiskController extends Controller
{

    public function index(Request $request)
    {
        $query = Risk::query();

        if ($request->filled('filter_date')) {
            $query->whereDate('created_at', $request->filter_date);
        }

        $risks = $query->orderBy('created_at', 'desc')->get();
        $projets = Projet::all();

        return view('risks.index', compact('risks', 'projets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $projets = Projet::all();

        if ($request->wantsJson()) {
            return response()->json([
                'projets' => $projets,
            ]);
        }

        return view('risks.create', compact('projets'));
    }



public function store(Request $request)
{
    $validated = $request->validate([
        'type' => 'required|string|max:100',
        'category' => 'required|string|max:100',
        'location' => 'required|string|max:255',
        'raised_by' => 'required|string|max:100',
        'profile' => 'nullable|string|max:100',
        'description' => 'required|string',
        'gravity_index' => 'required|integer|min:1|max:5',
        'probability_index' => 'required|integer|min:1|max:5',
        'projet' => 'nullable|string|max:255',
        'attachment' => 'nullable|file|max:2048',
    ]);

    if ($request->hasFile('attachment')) {
        $validated['attachment'] = $request->file('attachment')->store('risks', 'public');
    }

    // Calcul automatique de la criticité
    $score = $validated['gravity_index'] * $validated['probability_index'];

    if ($score >= 15) {
        $validated['criticality'] = 'ÉLEVÉE';
    } elseif ($score >= 6) {
        $validated['criticality'] = 'Modérée';
    } else {
        $validated['criticality'] = 'Faible';
    }

    Risk::create($validated);

    if ($request->wantsJson()) {
        return response()->json(['success' => 'Risk added successfully']);
    }



    return redirect()->route('risks.index')->with('success', 'Risque ajouté avec succès');
}

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Risk $risk)
    {
        $projets = Projet::all();

        if ($request->wantsJson()) {
            return response()->json([
                'risk' => $risk,
                'projets' => $projets,
            ]);
        }

        return view('risks.show', compact('risk', 'projets'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Risk $risk)
    {
        $projets = Projet::all();

        if ($request->wantsJson()) {
            return response()->json([
                'risk' => $risk,
                'projets' => $projets,
            ]);
        }

        return view('risks.edit', compact('risk', 'projets'));
    }

    public function update(Request $request, Risk $risk)
{
    $validated = $request->validate([
        'type' => 'required|string|max:100',
        'category' => 'required|string|max:100',
        'location' => 'required|string|max:255',
        'raised_by' => 'required|string|max:100',
        'description' => 'required|string',
        'gravity_index' => 'required|integer|min:1|max:5',
        'probability_index' => 'required|integer|min:1|max:5',
        'projet_id' => 'nullable|exists:projets,id',
        'attachment' => 'nullable|file|max:2048',
    ]);

    if ($request->hasFile('attachment')) {
        $validated['attachment'] = $request->file('attachment')->store('risks', 'public');
    }

    $score = $validated['gravity_index'] * $validated['probability_index'];
    $validated['criticality'] = $score >= 15 ? 'ÉLEVÉE' : ($score >= 6 ? 'Modérée' : 'Faible');

    $risk->update($validated);

    if ($request->wantsJson()) {
        return response()->json(['success' => 'Risk updated successfully']);
    }

    return redirect()->route('risks.index')->with('success', 'Risque mis à jour avec succès');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Risk $risk)
    {
        $risk->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => 'RISK deleted successfully']);
        }

        return redirect()->route('risks.index')
            ->with('success', 'Sites deleted successfully');
    }

public function exportPDF(Request $request)
{
    $date = $request->filter_date;
    $risks = Risk::whereDate('created_at', $date)->get();

    $pdf = Pdf::loadView('risks.pdf', ['risks' => $risks, 'date' => $date]);

    return $pdf->download('risques_' . $date . '.pdf');
}

}
