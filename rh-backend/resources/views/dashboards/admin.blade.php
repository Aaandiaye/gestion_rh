@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Tableau de bord - Administrateur</h1>

    <div class="grid grid-cols-3 gap-6">
        <div class="bg-white shadow rounded p-5 text-center">
            <h2 class="text-gray-600 font-semibold">Total employés</h2>
            <p class="text-3xl font-bold text-blue-600 mt-2">{{ \App\Models\User::count() }}</p>
        </div>
        <div class="bg-white shadow rounded p-5 text-center">
            <h2 class="text-gray-600 font-semibold">Total congés</h2>
            <p class="text-3xl font-bold text-yellow-600 mt-2">{{ \App\Models\Conges::count() }}</p>
        </div>
        <div class="bg-white shadow rounded p-5 text-center">
            <h2 class="text-gray-600 font-semibold">Pointages aujourd'hui</h2>
            <p class="text-3xl font-bold text-green-600 mt-2">{{ \App\Models\Pointages::whereDate('date', now())->count() }}</p>
        </div>
        
    </div>

    <div class="mt-8 flex gap-4">
        <a href="{{ route('employes.index') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">Gérer les employés</a>
        <a href="{{ route('conges.index') }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded">Gérer les congés</a>
        <a href="{{ route('pointages.index') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded">Voir les pointages</a>
    </div>
</div>
@endsection
