<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Stock Manager</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800">

<!-- 🔝 NAVBAR -->
<header class="bg-white shadow-md">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">

        <!-- LOGO -->
        <h1 class="text-xl font-bold text-green-600">
            📦 StockManager
        </h1>

        <!-- MENU -->
        <nav class="flex items-center gap-6">

            <a href="/" class="hover:text-green-600">Accueil</a>
            <a href="/dashboard" class="hover:text-green-600">Dashboard</a>
            <a href="/products" class="hover:text-green-600">Produits</a>
            <a href="{{ route('report') }}" class="hover:text-green-600"> Rapport</a>

            @auth
                <!-- UTILISATEUR -->
                <div class="flex items-center gap-4">

                    <span class="text-gray-600 font-medium">
                        👤 {{ Auth::user()->name }}
                    </span>

                    <!-- LOGOUT -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                            Déconnexion
                        </button>
                    </form>

                </div>
            @endauth

            @guest
                <a href="/login" class="hover:text-green-600">Connexion</a>
                <a href="/register"
                   class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                    Inscription
                </a>
            @endguest

        </nav>

    </div>
</header>

<!-- 📄 CONTENU -->
<main>
    @yield('content')
</main>

<!-- 🔻 FOOTER -->
<footer class="bg-gray-900 text-white mt-20">
    <div class="container mx-auto px-6 py-10 grid md:grid-cols-3 gap-8">

        <div>
            <h2 class="font-bold text-lg mb-3">📦 StockManager</h2>
            <p class="text-gray-400">
                Gérez vos stocks facilement et évitez les ruptures.
            </p>
        </div>

        <div>
            <h2 class="font-bold mb-3">Liens rapides</h2>
            <ul class="space-y-2 text-gray-400">
                <li><a href="/" class="hover:text-white">Accueil</a></li>
                <li><a href="/dashboard" class="hover:text-white">Dashboard</a></li>
                <li><a href="/products" class="hover:text-white">Produits</a></li>
            </ul>
        </div>

        <div>
            <h2 class="font-bold mb-3">Contact</h2>
            <p class="text-gray-400">Email: ebahanastasiegaelle@gmail.com</p>
            <p class="text-gray-400">Téléphone: +237 670200105</p>
        </div>

    </div>

    <div class="text-center text-gray-500 py-4 border-t border-gray-700">
        © {{ date('Y') }} StockManager - Tous droits réservés
    </div>
</footer>

</body>
</html>