@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
      <h2 class="text-center mb-4">Modifier l’employé : {{ $user->prenom }} {{ $user->nom }}</h2>

    <form action="{{ route('employes.update', $user->id) }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-bold mb-1" for="nom">Nom</label>
            <input type="text" name="nom" id="nom" class="border p-2 w-full rounded" value="{{ old('nom', $user->nom) }}" required>
            @error('nom')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-bold mb-1" for="prenom">Prénom</label>
            <input type="text" name="prenom" id="prenom" class="border p-2 w-full rounded" value="{{ old('prenom', $user->prenom) }}" required>
            @error('prenom')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-bold mb-1" for="poste">Poste</label>
            <input type="text" name="poste" id="poste" class="border p-2 w-full rounded" value="{{ old('poste', $user->poste) }}">
            @error('poste')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-bold mb-1" for="service">Service</label>
            <input type="text" name="service" id="service" class="border p-2 w-full rounded" value="{{ old('service', $user->service) }}">
            @error('service')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-bold mb-1" for="date_embauche">Date d'embauche</label>
            <input type="date" name="date_embauche" id="date_embauche" class="border p-2 w-full rounded" value="{{ old('date_embauche', $user->date_embauche) }}">
            @error('date_embauche')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-bold mb-1" for="type_contrat">Type de contrat</label>
            <select name="type_contrat" id="type_contrat" class="border p-2 w-full rounded" required>
                <option value="">-- Sélectionnez un type de contrat --</option>
                <option value="CDI" {{ old('type_contrat', $user->type_contrat) == 'CDI' ? 'selected' : '' }}>CDI</option>
                <option value="CDD" {{ old('type_contrat', $user->type_contrat) == 'CDD' ? 'selected' : '' }}>CDD</option>
                <option value="Stage" {{ old('type_contrat', $user->type_contrat) == 'Stage' ? 'selected' : '' }}>Stage</option>
                <option value="Alternance" {{ old('type_contrat', $user->type_contrat) == 'Alternance' ? 'selected' : '' }}>Alternance</option>
            </select>
            @error('type_contrat')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-bold mb-1" for="contact">Contact</label>
            <input type="text" name="contact" id="contact" class="border p-2 w-full rounded" value="{{ old('contact', $user->contact) }}">
            @error('contact')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Mettre à jour</button>
            <a href="{{ route('employes.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 transition">Annuler</a>
        </div>
    </form>
</div>
@endsection
