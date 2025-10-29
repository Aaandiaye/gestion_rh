@extends('layouts.app')

@section('title', 'Liste des pointages')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Liste des pointages</h1>

    @if(auth()->user()->role === 'employe')
        <div class="mb-4 flex justify-end">
            <a href="{{ route('pointages.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg">
                + Nouveau pointage
            </a>
        </div>
    @endif

    @if(auth()->user()->role === 'responsable' || auth()->user()->role === 'admin')
        <div class="mb-6 text-right">
            <a href="{{ route('pointages.rapport') }}"
               class="bg-gray-700 hover:bg-gray-800 text-white font-semibold py-2 px-4 rounded-lg">
                Voir les rapports de présence
            </a>
        </div>
    @endif
    
    @if(isset($pointages) && $pointages->isNotEmpty())
        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="min-w-full border border-gray-200">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="py-3 px-4 border-b">#</th>
                        <th class="py-3 px-4 border-b">Employé</th>
                        <th class="py-3 px-4 border-b">Date</th>
                        <th class="py-3 px-4 border-b">Heure d’arrivée</th>
                        <th class="py-3 px-4 border-b">Heure de départ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pointages as $pointage)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 border-b">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4 border-b">
                                {{ $pointage->employe->nom ?? '—' }} {{ $pointage->employe->prenom ?? '' }}
                            </td>
                            <td class="py-3 px-4 border-b">{{ $pointage->date ?? '—' }}</td>
                            <td class="py-3 px-4 border-b">{{ $pointage->heure_arrivee ?? '—' }}</td>
                            <td class="py-3 px-4 border-b">{{ $pointage->heure_depart ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-gray-500 text-center py-6">Aucun pointage trouvé.</p>
    @endif
</div>
@endsection
