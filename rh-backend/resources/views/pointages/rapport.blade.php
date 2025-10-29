@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Rapport de présence ({{ ucfirst($periode) }})</h1>

    <form action="{{ route('pointages.rapport') }}" method="GET" class="mb-4">
        <select name="periode" class="border rounded px-3 py-2">
            <option value="journalier" {{ $periode == 'journalier' ? 'selected' : '' }}>Journalier</option>
            <option value="hebdomadaire" {{ $periode == 'hebdomadaire' ? 'selected' : '' }}>Hebdomadaire</option>
            <option value="mensuel" {{ $periode == 'mensuel' ? 'selected' : '' }}>Mensuel</option>
        </select>
        <button class="bg-blue-600 text-white px-4 py-2 rounded ml-2">Générer</button>
    </form>

    @include('pointages.index', ['pointages' => $pointages])
</div>
@endsection
