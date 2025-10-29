<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Gestion-RH') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 min-h-screen">

   
    <nav class="bg-blue-900 text-white p-4 flex justify-between items-center shadow-md">
        {{-- Logo + Nom --}}
        <div class="flex items-center space-x-3">
            <img src="{{ asset('images/logoSupdeco.jpg') }}" alt="SUPDECO" class="h-10 w-auto">
            <a href="{{ route('dashboard') }}" class="text-lg font-semibold hover:text-blue-200 transition">
                {{ config('app.name', 'Gestion-RH') }}
            </a>
        </div>

    @auth
    <div class="flex items-center space-x-4 text-sm">
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('dashboard') }}" class="hover:text-blue-300 transition">Dashboard</a>
            <a href="{{ route('employes.index') }}" class="hover:text-blue-300 transition">Employés</a>
            <a href="{{ route('conges.index') }}" class="hover:text-blue-300 transition">Congés</a>
            <a href="{{ route('pointages.index') }}" class="hover:text-blue-300 transition">Pointages</a>
        @elseif(auth()->user()->role === 'responsable')
            <a href="{{ route('dashboard') }}" class="hover:text-blue-300 transition">Dashboard</a>
            <a href="{{ route('conges.index') }}" class="hover:text-blue-300 transition">Congés à valider</a>
            <a href="{{ route('pointages.index') }}" class="hover:text-blue-300 transition">Pointages</a>
        @elseif(auth()->user()->role === 'employe')
            <a href="{{ route('dashboard') }}" class="hover:text-blue-300 transition">Dashboard</a>
            <a href="{{ route('employes.show', auth()->user()->id) }}" class="hover:text-blue-300 transition">Ma fiche</a>
            <a href="{{ route('conges.create') }}" class="hover:text-blue-300 transition">Demander un congé</a>
            <a href="{{ route('pointages.create') }}" class="hover:text-blue-300 transition">Pointer</a>
        @endif
                <span class="ml-4 font-medium text-gray-100">{{ auth()->user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}" class="inline ml-4">
                    @csrf
                    <button type="submit" class="bg-blue-700 hover:bg-blue-600 px-3 py-1 rounded-md text-white transition">
                        Se déconnecter
                    </button>
                </form>
            </div>
        @endauth
    </nav>

    <main class="container mx-auto px-6 py-6">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 border border-green-300 rounded">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </main>

</body>
</html>
