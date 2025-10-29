@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Tableau de bord - Responsable</h1>

    <!-- @php
    $conges = \App\Models\Conges::with('user')->get();
    @endphp -->

    <div class="grid grid-cols-2 gap-6 mb-6">
    <div class="bg-white shadow rounded p-5 text-center">
        <h2 class="text-gray-600 font-semibold">Congés à valider</h2>
        <p class="text-2xl font-bold text-yellow-600 mt-2">{{ \App\Models\Conges::where('statut','en_attente')->count() }}</p>
    </div>
    <div class="bg-white shadow rounded p-5 text-center">
        <h2 class="text-gray-600 font-semibold">Pointages manquants aujourd'hui</h2>
        <p class="text-2xl font-bold text-red-600 mt-2">{{ \App\Models\Pointages::whereDate('date', now())->whereNull('heure_arrivee')->count() }}</p>
    </div>
    </div>

    <div class="mt-8 flex gap-4">
        <a href="{{ route('conges.index') }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded">Gérer les congés</a>
        <a href="{{ route('pointages.index') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded">Voir les pointages</a>
    </div>
</div>
@endsection
