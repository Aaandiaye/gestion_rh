@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Liste des congés</h1>

    @if(auth()->user()->role === 'employe')
        <div class="mb-4 flex justify-end">
            <a href="{{ route('conges.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg">
                + Nouveau congé
            </a>
        </div>
    @endif

    <h2 class="text-xl mb-2 font-semibold">Congés en attente</h2>
    @if($conges->isEmpty())
        <p class="text-gray-500 text-center py-4">Aucun congé en attente.</p>
    @else
        <div class="overflow-x-auto bg-white shadow rounded-lg mb-6">
            <table class="min-w-full border border-gray-200">
                <thead class="bg-gray-100">
                    <tr class="text-left text-gray-700">
                        <th class="py-3 px-4 border-b">#</th>
                        <th class="py-3 px-4 border-b">Employé</th>
                        <th class="py-3 px-4 border-b">Date début</th>
                        <th class="py-3 px-4 border-b">Date fin</th>
                        <th class="py-3 px-4 border-b">Motif</th>
                        <th class="py-3 px-4 border-b text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($conges as $conge)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4 border-b">{{ $loop->iteration }}</td>
                        <td class="py-3 px-4 border-b">{{ $conge->user->nom }} {{ $conge->user->prenom }}</td>
                        <td class="py-3 px-4 border-b">{{ $conge->date_debut }}</td>
                        <td class="py-3 px-4 border-b">{{ $conge->date_fin }}</td>
                        <td class="py-3 px-4 border-b">{{ $conge->motif }}</td>
                        <td class="py-3 px-4 border-b text-center">
                            @if(auth()->user()->role === 'responsable' && $conge->statut === 'en_attente')
                                <div class="flex justify-center gap-2">
                                    <form action="{{ route('conges.approuver', $conge) }}" method="POST">
                                        @csrf
                                        <button class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                                            Approuver
                                        </button>
                                    </form>
                                    <form action="{{ route('conges.rejeter', $conge) }}" method="POST">
                                        @csrf
                                        <button class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                                            Rejeter
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <h2 class="text-xl mb-2 font-semibold">Historique des congés</h2>
    @if($historique->isEmpty())
        <p class="text-gray-500 text-center py-4">Aucun congé approuvé ou rejeté pour le moment.</p>
    @else
        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="min-w-full border border-gray-200">
                <thead class="bg-gray-100">
                    <tr class="text-left text-gray-700">
                        <th class="py-3 px-4 border-b">#</th>
                        <th class="py-3 px-4 border-b">Employé</th>
                        <th class="py-3 px-4 border-b">Date début</th>
                        <th class="py-3 px-4 border-b">Date fin</th>
                        <th class="py-3 px-4 border-b">Motif</th>
                        <th class="py-3 px-4 border-b">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($historique as $conge)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4 border-b">{{ $loop->iteration }}</td>
                        <td class="py-3 px-4 border-b">{{ $conge->user->nom }} {{ $conge->user->prenom }}</td>
                        <td class="py-3 px-4 border-b">{{ $conge->date_debut }}</td>
                        <td class="py-3 px-4 border-b">{{ $conge->date_fin }}</td>
                        <td class="py-3 px-4 border-b">{{ $conge->motif }}</td>
                        <td class="py-3 px-4 border-b">
                            <span class="@if($conge->statut == 'approuve') text-green-600 @else text-red-600 @endif font-semibold">
                                {{ ucfirst($conge->statut) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
