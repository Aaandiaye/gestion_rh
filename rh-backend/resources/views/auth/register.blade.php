<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-10 rounded-2xl shadow-lg w-full max-w-md">
    <img src="{{ asset('images/logoSupdeco.jpg') }}" alt="Logo Supdeco" class="w-24 mx-auto mb-6">

    <h1 class="text-2xl font-bold text-center text-blue-800 mb-6">Créer un compte</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-gray-700">Nom</label>
            <input type="text" name="nom" value="{{ old('nom') }}" required autofocus
                   class="w-full border rounded p-2 mt-1 focus:ring-2 focus:ring-blue-800 outline-none">
        </div>

        <div>
            <label class="block text-gray-700">Prénom</label>
            <input type="text" name="prenom" value="{{ old('prenom') }}" required
                   class="w-full border rounded p-2 mt-1 focus:ring-2 focus:ring-blue-800 outline-none">
        </div>

        <div>
            <label class="block text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full border rounded p-2 mt-1 focus:ring-2 focus:ring-blue-800 outline-none">
        </div>

        <div>
            <label class="block text-gray-700">Mot de passe</label>
            <input type="password" name="password" required
                   class="w-full border rounded p-2 mt-1 focus:ring-2 focus:ring-blue-800 outline-none">
        </div>

        <div>
            <label class="block text-gray-700">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" required
                   class="w-full border rounded p-2 mt-1 focus:ring-2 focus:ring-blue-800 outline-none">
        </div>

        <button type="submit" class="w-full bg-yellow-500 text-white py-2 rounded hover:bg-yellow-600 transition">
            S’inscrire
        </button>

        <p class="text-center text-gray-600 mt-4">
            Déjà un compte ? 
            <a href="{{ route('login') }}" class="text-blue-800 hover:underline">Connectez-vous</a>
        </p>
    </form>
</div>

</body>
</html>
