<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue - Système RH SUPDECO</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 via-white to-blue-100">

    <div class="bg-white/90 backdrop-blur-md shadow-2xl rounded-3xl p-10 max-w-lg w-full text-center border border-gray-100">
        
        <div class="flex justify-center mb-6">
            <img src="{{ asset('images/logoSupdeco.jpg') }}" alt="SUPDECO Dakar" class="w-32 h-auto">
        </div>

        <h1 class="text-3xl font-bold text-gray-800 mb-3">Bienvenue au Système RH</h1>
        <p class="text-gray-600 mb-8 text-sm">Plateforme de gestion du personnel - SUPDECO Dakar</p>

        <div class="flex flex-col space-y-4">
            <a href="{{ route('login') }}" 
               class="bg-blue-600 text-white py-3 rounded-xl shadow-md hover:shadow-lg hover:bg-blue-700 transition duration-300 font-semibold">
               Se connecter
            </a>

            <a href="{{ route('register') }}" 
               class="bg-gray-200 text-gray-800 py-3 rounded-xl hover:bg-gray-300 transition duration-300 font-semibold">
               S’inscrire
            </a>
        </div>
        
        <div class="mt-10 border-t border-gray-200 pt-4 text-xs text-gray-400">
            © {{ date('Y') }} SUPDECO Dakar – Tous droits réservés.
        </div>
    </div>

</body>
</html>
