<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Pointages;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Http\middleware\RoleMiddleware;

class PointageController extends Controller
{
     public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin' || $user->role === 'responsable') {
            $pointages = Pointages::with('employe')->latest()->get();
        } else {
            $pointages = Pointages::where('user_id', $user->id)->latest()->get();
        }

        return view('pointages.index', compact('pointages'));
    }

    public function create()
    {
        return view('pointages.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'date' => 'required|date',
            'heure_arrivee' => 'required',
            'heure_depart' => 'required|after_or_equal:heure_arrivee',
            'note' => 'nullable|string',
        ]);
        $validated['user_id'] = $user->id;
        Pointages::create($validated);
        return redirect()->route('pointages.index')->with('success', 'Pointage enregistré !');
    }

    public function show(Pointages $pointage)
    {
        return view('pointages.show', compact('pointage'));
    }

    public function rapport(Request $request)
    {
        $periode = $request->input('periode', 'journalier');
        $today = Carbon::today();

        if ($periode === 'hebdomadaire') {
            $pointages = Pointages::whereBetween('date', [$today->startOfWeek(), $today->endOfWeek()])->get();
        } elseif ($periode === 'mensuel') {
            $pointages = Pointages::whereMonth('date', $today->month)->get();
        } else {
            $pointages = Pointages::whereDate('date', $today)->get();
        }

        return view('pointages.rapport', compact('pointages', 'periode'));
    }
}
