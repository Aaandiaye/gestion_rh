<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Conges;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CongeController extends Controller
{
    public function index()
{
    $user = auth()->user();

    if ($user->role === 'responsable') {
        $conges = Conges::where('statut', 'en_attente')->get();
        $historique = Conges::whereIn('statut', ['approuve','rejete'])->get();
    } elseif ($user->role === 'admin') {
        $conges = Conges::all();
        $historique = Conges::whereIn('statut', ['approuve','rejete'])->get();
    } else { // employé
        $conges = $user->conges; 
        $historique = $user->conges()->whereIn('statut', ['approuve','rejete'])->get();
    }

    return view('conges.index', compact('conges', 'historique'));
}

    public function create()
    {
        return view('conges.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
            'motif' => ['required', 'string', 'max:255'],
        ]);

        Conges::create([
            'user_id' => Auth::id(),
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'motif' => $request->motif,
            'statut' => 'en_attente',
        ]);


        return redirect()->route('conges.index')->with('success', 'Congé créé avec succès.');
    }

    public function show(Conges $conge)
    {
        return view('conges.show', compact('conge'));
    }

    /**
     * Validation ou rejet (admin / responsable)
     */
    public function update(Request $request, Conge $conge)
    {
        $validated = $request->validate([
            'statut' => 'required|in:approuve,rejete',
        ]);

        $conge->update(['statut' => $validated['statut']]);

        return redirect()->route('conges.index')->with('success', 'Statut du congé mis à jour.');
    }

    /**
     * Suppression d'une demande (si besoin)
     */
    public function destroy(Conge $conge)
    {
        $user = Auth::user();

        // L'employé ne peut supprimer que sa propre demande
        if ($user->id !== $conge->user_id && $user->role !== 'admin') {
            abort(403, 'Accès refusé.');
        }

        $conge->delete();
        return redirect()->route('conges.index')->with('success', 'Demande supprimée avec succès.');
    }

    public function approuver(Conges $conge)
{
    $conge->statut = 'approuve';
    //$conge->approuveur_id = auth()->id();
    $conge->save();

    return redirect()->route('conges.index')
                     ->with('success', 'Congé approuvé avec succès.');
}
    public function rejeter(Conges $conge)
{
    $conge->statut = 'rejete';
    //$conge->approuveur_id = auth()->id(); 
    $conge->save();

    return redirect()->route('conges.index')
                     ->with('success', 'Congé rejeté avec succès.');
}
}