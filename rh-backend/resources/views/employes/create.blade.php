@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Ajouter un nouvel employé</h1>

    <form action="{{ route('employes.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
        @csrf

        <div>
            <label class="block font-bold mb-1" for="nom">Nom</label>
            <input type="text" name="nom" id="nom" class="border p-2 w-full rounded" value="{{ old('nom') }}" required>
            @error('nom')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-bold mb-1" for="prenom">Prénom</label>
            <input type="text" name="prenom" id="prenom" class="border p-2 w-full rounded" value="{{ old('prenom') }}" required>
            @error('prenom')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-bold mb-1" for="poste">Poste</label>
            <input type="text" name="poste" id="poste" class="border p-2 w-full rounded" value="{{ old('poste') }}">
            @error('poste')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-bold mb-1" for="service">Service</label>
            <input type="text" name="service" id="service" class="border p-2 w-full rounded" value="{{ old('service') }}">
            @error('service')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-bold mb-1" for="date_embauche">Date d'embauche</label>
            <input type="date" name="date_embauche" id="date_embauche" class="border p-2 w-full rounded" value="{{ old('date_embauche') }}">
            @error('date_embauche')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-bold mb-1" for="type_contrat">Type de contrat</label>
            <select name="type_contrat" id="type_contrat" class="border p-2 w-full rounded" required>
                <option value="">-- Sélectionnez un type de contrat --</option>
                <option value="CDI" {{ old('type_contrat') == 'CDI' ? 'selected' : '' }}>CDI</option>
                <option value="CDD" {{ old('type_contrat') == 'CDD' ? 'selected' : '' }}>CDD</option>
                <option value="Stage" {{ old('type_contrat') == 'Stage' ? 'selected' : '' }}>Stage</option>
                <option value="Alternance" {{ old('type_contrat') == 'Alternance' ? 'selected' : '' }}>Alternance</option>
            </select>
            @error('type_contrat')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-bold mb-1" for="contact">Contact</label>
            <input type="text" name="contact" id="contact" class="border p-2 w-full rounded" value="{{ old('contact') }}">
            @error('contact')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">Enregistrer</button>
            <a href="{{ route('employes.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 transition">Annuler</a>
        </div>
    </form>
</div>
@endsection
