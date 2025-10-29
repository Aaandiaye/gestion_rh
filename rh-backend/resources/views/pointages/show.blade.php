@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Détail du pointage</h1>

    <div class="bg-white p-6 rounded shadow">
        <p><strong>Employé :</strong> {{ $pointage->user->prenom }} {{ $pointage->employe->nom }}</p>
        <p><strong>Date :</strong> {{ $pointage->date->toDateString() }}</p>
        <p><strong>Heure d'arrivée :</strong> {{ $pointage->heure_arrivee }}</p>
        <p><strong>Heure de départ :</strong> {{ $pointage->heure_depart }}</p>
        <p><strong>Note :</strong> {{ $pointage->note ?? 'Aucune' }}</p>
    </div>

    <div class="mt-4">
        <a href="{{ route('pointages.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded">Retour à la liste</a>
    </div>
</div>
@endsection
