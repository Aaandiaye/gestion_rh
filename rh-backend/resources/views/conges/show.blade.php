@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Détail du congé</h1>

    <div class="bg-white shadow p-4 rounded mb-4">
        <p><strong>Employé :</strong> {{ $conge->user->name ?? ($conge->user->prenom.' '.$conge->user->nom) }}</p>
        <p><strong>Début :</strong> {{ $conge->date_debut->format('d/m/Y') }}</p>
        <p><strong>Fin :</strong> {{ $conge->date_fin->format('d/m/Y') }}</p>
        <p><strong>Motif :</strong> {{ $conge->motif ?? 'Aucun' }}</p>
        <p><strong>Statut :</strong> 
            <span class="{{ $conge->statut === 'approuve' ? 'text-green-600' : ($conge->statut === 'rejete' ? 'text-red-600' : 'text-yellow-600') }}">
                {{ ucfirst($conge->statut) }}
            </span>
        </p>

        <!-- @if($conge->approuveur)
            <p><strong>Approuvé par :</strong> {{ $conge->approuveur->name ?? ($conge->approuveur->prenom.' '.$conge->approuveur->nom) }}</p>
        @endif -->
    </div>

    @if(auth()->user()->role === 'responsable' || auth()->user()->role === 'admin')
        @if($conge->statut === 'en_attente')
        <div class="flex gap-2 mb-4">
            <form action="{{ route('conges.approuver', $conge) }}" method="POST">
                @csrf
                <button class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Approuver</button>
            </form>
            <form action="{{ route('conges.rejeter', $conge) }}" method="POST">
                @csrf
                <button class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Refuser</button>
            </form>
        </div>
        @endif
    @endif

    <a href="{{ route('conges.index') }}" class="text-blue-600 hover:underline">← Retour à la liste</a>
</div>
@endsection
