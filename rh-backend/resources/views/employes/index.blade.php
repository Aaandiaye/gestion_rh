@extends('layouts.app')

@section('content')

<div class="container mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Liste des employés</h1>
        <a href="{{ route('employes.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Ajouter un employé</a>
    </div>

    @if($employes->isEmpty())
        <p>Aucun employé trouvé.</p>
    @else
        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4 text-left">Prénom</th>
                        <th class="py-2 px-4 text-left">Nom</th>
                        <th class="py-2 px-4 text-left">Poste</th>
                        <th class="py-2 px-4 text-left">Service</th>
                        <th class="py-2 px-4 text-left">Type de contrat</th>
                        <th class="py-2 px-4 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employes as $emp)
                        <tr class="border-t hover:bg-gray-50 transition">
                            <td class="py-2 px-4">{{ $emp->prenom }}</td>
                            <td class="py-2 px-4">{{ $emp->nom }}</td>
                            <td class="py-2 px-4">{{ $emp->poste ?? '-' }}</td>
                            <td class="py-2 px-4">{{ $emp->service ?? '-' }}</td>
                            <td class="py-2 px-4">{{ $emp->type_contrat ?? '-' }}</td>
                            <td class="py-2 px-4 space-x-2">

                                <a href="{{ route('employes.show', $emp->id) }}" class="text-blue-600 hover:underline">Voir</a>
                                <a href="{{ route('employes.edit', $emp->id) }}" class="text-yellow-600 hover:underline">Éditer</a>

                                <form action="{{ route('employes.destroy', $emp->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Supprimer cet employé ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $employes->links() }}
        </div>
    @endif
</div>

@endsection
