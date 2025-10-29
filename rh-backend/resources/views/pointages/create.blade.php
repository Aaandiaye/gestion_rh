@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Ajouter un pointage</h1>

    <form action="{{ route('pointages.store') }}" method="POST" class="bg-white p-6 rounded shadow">
        @csrf

        @if(auth()->user()->role === 'admin')
        <div class="mb-4">
            <label for="employe_id" class="block mb-1 font-bold">Employé</label>
            <select name="employe_id" id="employe_id" class="w-full border p-2 rounded" required>
                @foreach($users as $e)
                    <option value="{{ $e->id }}">{{ $e->prenom }} {{ $e->nom }}</option>
                @endforeach
            </select>
        </div>
        @endif

        <div class="mb-4">
            <label for="date" class="block mb-1 font-bold">Date</label>
            <input type="date" name="date" id="date" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label for="heure_arrivee" class="block mb-1 font-bold">Heure d'arrivée</label>
            <input type="time" name="heure_arrivee" id="heure_arrivee" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label for="heure_depart" class="block mb-1 font-bold">Heure de départ</label>
            <input type="time" name="heure_depart" id="heure_depart" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label for="note" class="block mb-1 font-bold">Note</label>
            <textarea name="note" id="note" class="w-full border p-2 rounded"></textarea>
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Enregistrer</button>
    </form>
</div>
@endsection
