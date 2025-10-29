@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <h1 class="text-2xl font-bold mb-6">
    Fiche employé : 
    </h1>

    <div class="bg-white shadow rounded p-6 mb-6 space-y-2">
        <h2 class="text-lg font-semibold mb-3 text-gray-700 border-b pb-2">Informations générales</h2>
        <p><span class="font-bold">Nom :</span> {{ $user->nom ?? '-' }}</p>
        <p><span class="font-bold">Prénom :</span> {{ $user->prenom ?? '-' }}</p>
        <p><span class="font-bold">Poste :</span> {{ $user->poste ?? '-' }}</p>
        <p><span class="font-bold">Service :</span> {{ $user->service ?? '-' }}</p>
        <p><span class="font-bold">Date d'embauche :</span> 
            {{ $user->date_embauche ? \Carbon\Carbon::parse($user->date_embauche)->format('d/m/Y') : '-' }}
        </p>
        <p><span class="font-bold">Type de contrat :</span> {{ $user->type_contrat ?? '-' }}</p>
        <p><span class="font-bold">Contact :</span> {{ $user->contact ?? '-' }}</p>
    </div>

    <!-- Historique des congés -->
    <!-- <div class="bg-white shadow rounded p-6 mb-6">
        <h2 class="text-lg font-semibold mb-3 text-gray-700 border-b pb-2">Historique des congés</h2>
        <table class="min-w-full bg-white">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-2 px-4 text-left">Type</th>
                    <th class="py-2 px-4 text-left">Date début</th>
                    <th class="py-2 px-4 text-left">Date fin</th>
                    <th class="py-2 px-4 text-left">Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($user->conges as $conge)
                <tr class="border-t hover:bg-gray-50">
                    <td class="py-2 px-4">{{ $conge->type ?? '-' }}</td>
                    <td class="py-2 px-4">{{ \Carbon\Carbon::parse($conge->date_debut)->format('d/m/Y') }}</td>
                    <td class="py-2 px-4">{{ \Carbon\Carbon::parse($conge->date_fin)->format('d/m/Y') }}</td>
                    <td class="py-2 px-4">{{ $conge->statut ?? '-' }}</td>
                </tr>
                @empty -->
                <!-- <tr>
                    <td colspan="4" class="py-3 px-4 text-center text-gray-500">Aucun congé enregistré</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div> -->

    <!-- Historique des absences / pointages -->
    <!-- <div class="bg-white shadow rounded p-6">
        <h2 class="text-lg font-semibold mb-3 text-gray-700 border-b pb-2">Historique des absences / pointages</h2> -->

        <!-- Formulaire de saisie de pointage -->
        <!-- <div class="bg-gray-50 p-4 rounded mb-4 shadow-inner">
            <form action="{{ route('pointages.store', $user) }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium">Date</label>
                    <input type="date" name="date" class="border p-2 w-full rounded" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">Heure d'arrivée</label>
                    <input type="time" name="heure_arrivee" class="border p-2 w-full rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium">Heure de départ</label>
                    <input type="time" name="heure_depart" class="border p-2 w-full rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium">Note</label> -->
                    <!-- <input type="text" name="note" class="border p-2 w-full rounded" placeholder="Ex: Retard justifié">
                </div>
                <div class="col-span-full flex justify-end">
                    <button class="mt-2 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
                        Ajouter le pointage
                    </button>
                </div>
            </form>
        </div> -->

        <!-- Tableau des pointages -->
        <!-- <table class="min-w-full bg-white">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-2 px-4 text-left">Date</th>
                    <th class="py-2 px-4 text-left">Arrivée</th>
                    <th class="py-2 px-4 text-left">Départ</th>
                    <th class="py-2 px-4 text-left">Note</th>
                </tr>
            </thead>
            <tbody>
                @forelse($user->pointages as $p)
                <tr class="border-t hover:bg-gray-50">
                    <td class="py-2 px-4">{{ \Carbon\Carbon::parse($p->date)->format('d/m/Y') }}</td>
                    <td class="py-2 px-4">{{ $p->heure_arrivee ?? '-' }}</td>
                    <td class="py-2 px-4">{{ $p->heure_depart ?? '-' }}</td> -->
                    <!-- <td class="py-2 px-4">{{ $p->note ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-3 px-4 text-center text-gray-500">Aucun pointage enregistré</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div> -->

    <div class="mt-6">
        <a href="{{ route('employes.index') }}" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
            Retour à la liste
        </a>
    </div>

</div>
@endsection
