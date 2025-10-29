@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Modifier le congé</h1>

    <form action="{{ route('conges.update', $conge) }}" method="POST" class="bg-white shadow p-4 rounded space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold mb-1">Employé</label>
            <select name="user_id" class="border p-2 w-full rounded">
                @foreach($employes as $employe)
                    <option value="{{ $employe->id }}" {{ $conge->user_id == $employe->id ? 'selected' : '' }}>
                        {{ $employe->name ?? ($employe->prenom.' '.$employe->nom) }}
                    </option>
                @endforeach
            </select>
            @error('user_id') <p class="text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1">Début</label>
            <input type="date" name="date_debut" value="{{ $conge->date_debut->toDateString() }}" class="border p-2 w-full rounded">
            @error('date_debut') <p class="text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1">Fin</label>
            <input type="date" name="date_fin" value="{{ $conge->date_fin->toDateString() }}" class="border p-2 w-full rounded">
            @error('date_fin') <p class="text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1">Motif</label>
            <textarea name="motif" class="border p-2 w-full rounded">{{ $conge->motif }}</textarea>
            @error('motif') <p class="text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1">Statut</label>
            <select name="statut" class="border p-2 w-full rounded">
                <option value="en_attente" {{ $conge->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                <option value="approuve" {{ $conge->statut == 'approuve' ? 'selected' : '' }}>Approuvé</option>
                <option value="rejete" {{ $conge->statut == 'rejete' ? 'selected' : '' }}>Rejeté</option>
            </select>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Mettre à jour</button>
            <a href="{{ route('conges.index') }}" class="text-blue-600 hover:underline self-center">Annuler</a>
        </div>
    </form>
</div>
@endsection
