<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\middleware\RoleMiddleware;

class EmployeController extends Controller
{
    public function index()
    {
    $employes = User::where('role', 'employe')->paginate(10);
    return view('employes.index', compact('employes'));
    //return response()->json(User::where('role', 'employe')->get());
    }

    public function create()
    {
        return view('employes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'poste' => 'nullable|string|max:255',
            'service' => 'nullable|string|max:255',
            'date_embauche' => 'nullable|date',
            'type_contrat' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:50',
            // 'email' => 'required|string|email|max:255|unique:users',
            // 'password' => 'required|string|min:8|confirmed',
        ]);

        // $validated['password'] = Hash::make($validated['password']);
        User::create($validated);
        return redirect()->route('employes.index')->with('success', 'Utilisateur créé avec succès.');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('employes.show', compact('user'));
    }

     public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('employes.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'poste' => 'nullable|string|max:255',
            'service' => 'nullable|string|max:255',
            'date_embauche' => 'nullable|date',
            'type_contrat' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:50',
        ]);
        $user = User::findOrFail($id);

        $user->update($validated);

        return redirect()->route('employes.index', $user)->with('success', 'Utilisateur mis à jour.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('employes.index')->with('success', 'Utilisateur supprimé.');
    }
}
