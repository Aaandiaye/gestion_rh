@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Mon espace - Employé</h1>

    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <p class="text-gray-700 mb-4">Bienvenue, {{ Auth::user()->prenom }} {{ Auth::user()->nom }}</p>

        <div class="flex gap-4 flex-wrap">
            <a href="{{ route('employes.show', Auth::id()) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">
                Ma fiche
            </a>
            <a href="{{ route('conges.create') }}" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded">
                Demander un congé
            </a>
            <a href="{{ route('pointages.index') }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-800 text-white rounded">
                Mes pointages
            </a>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white shadow rounded p-5 text-center">
            <h2 class="text-gray-600 font-semibold">Congés pris</h2>
            <p class="text-2xl font-bold text-yellow-600 mt-2">
                {{ Auth::user()->conges()->whereYear('date_debut', now()->year)->count() }}
            </p>
        </div>
        <div class="bg-white shadow rounded p-5 text-center">
            <h2 class="text-gray-600 font-semibold">Pointages ce mois</h2>
            <p class="text-2xl font-bold text-green-600 mt-2">
                {{ Auth::user()->pointages()->whereMonth('date', now()->month)->count() }}
            </p>
        </div>
        <div class="bg-white shadow rounded p-5 text-center">
            <h2 class="text-gray-600 font-semibold">Pointages aujourd'hui</h2>
            <p class="text-2xl font-bold text-blue-600 mt-2">
                {{ Auth::user()->pointages()->whereDate('date', now())->count() }}
            </p>
        </div>
    </div>
</div>
@endsection
