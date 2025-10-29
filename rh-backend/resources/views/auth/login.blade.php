<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-10 rounded-2xl shadow-lg w-full max-w-md">
    <img src="{{ asset('images/logoSupdeco.jpg') }}" alt="Logo Supdeco" class="w-24 mx-auto mb-6">

    <h1 class="text-2xl font-bold text-center text-blue-800 mb-6">Connexion</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full border rounded p-2 mt-1 focus:ring-2 focus:ring-blue-800 outline-none">
        </div>

        <div>
            <label class="block text-gray-700">Mot de passe</label>
            <input type="password" name="password" required
                   class="w-full border rounded p-2 mt-1 focus:ring-2 focus:ring-blue-800 outline-none">
        </div>

        <div class="flex items-center justify-between">
            <label class="inline-flex items-center">
                <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <span class="ml-2 text-gray-600">Se souvenir de moi</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-blue-800 hover:underline">
                    Mot de passe oublié ?
                </a>
            @endif
        </div>

        <button type="submit" class="w-full bg-yellow-500 text-white py-2 rounded hover:bg-yellow-600 transition">
            Se connecter
        </button>

        <p class="text-center text-gray-600 mt-4">
            Pas encore de compte ? 
            <a href="{{ route('register') }}" class="text-blue-800 hover:underline">Inscrivez-vous</a>
        </p>
    </form>
</div>

</body>
</html>
