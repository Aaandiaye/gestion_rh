@extends('layouts.app')
@section('title', 'Demande de congé')
@section('content')
<div class="container mx-auto p-6 max-w-lg">
     <h1 class="text-2xl font-bold mb-6">Nouvelle demande de congé</h1>

    <form action="{{ route('conges.store') }}" method="POST" method="POST" class="bg-white p-6 rounded shadow space-y-4">
        @csrf

        <div>
            <label for="date_debut" class="block font-medium mb-1">Date de début</label>
            <input type="date" name="date_debut" id="date_debut"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                   value="{{ old('date_debut') }}" required>
            @error('date_debut')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="date_fin" class="block font-medium mb-1">Date de fin</label>
            <input type="date" name="date_fin" id="date_fin"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                   value="{{ old('date_fin') }}" required>
            @error('date_fin')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="motif" class="block font-medium mb-1">Motif</label>
            <input type="text" name="motif" id="motif"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                   value="{{ old('motif') }}" placeholder="Ex: Congé annuel" required>
            @error('motif')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                Envoyer la demande
            </button>
        </div>
    </form>
</div>
@endsection
