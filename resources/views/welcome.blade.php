@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="relative bg-gradient-to-br from-green-600 via-emerald-500 to-teal-500 text-white py-32">
    <div class="container mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">

        <div>
            <h1 class="text-5xl font-extrabold leading-tight mb-6">
                Gérez vos stocks comme un pro 🚀
            </h1>

            <p class="text-lg mb-8 opacity-90">
                Suivez vos produits, anticipez les ruptures et boostez votre business avec une plateforme moderne.
            </p>

            <div class="space-x-4">
                <a href="/register" class="bg-white text-green-600 px-6 py-3 rounded-xl font-semibold shadow-lg hover:scale-105 transition">
                    Commencer
                </a>

                <a href="/login" class="border border-white px-6 py-3 rounded-xl hover:bg-white hover:text-green-600 transition">
                    Connexion
                </a>
            </div>
        </div>

        <div>
            <div class="bg-white/10 backdrop-blur-lg p-8 rounded-3xl shadow-2xl">
                <ul class="space-y-4 text-lg">
                    <li>✔ Gestion intelligente des produits</li>
                    <li>✔ Entrées / sorties en temps réel</li>
                    <li>✔ Alertes automatiques</li>
                    <li>✔ Dashboard avancé</li>
                </ul>
            </div>
        </div>

    </div>
</section>

<!-- FEATURES -->
<section class="py-20 bg-gray-100">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-bold">Fonctionnalités principales</h2>
    </div>

    <div class="container mx-auto px-6 grid md:grid-cols-3 gap-10">

        <div class="bg-white p-8 rounded-3xl shadow hover:shadow-xl transition">
            <h3 class="text-xl font-bold mb-4">📦 Produits</h3>
            <p>Gérez facilement votre catalogue produits.</p>
        </div>

        <div class="bg-white p-8 rounded-3xl shadow hover:shadow-xl transition">
            <h3 class="text-xl font-bold mb-4">📊 Suivi</h3>
            <p>Visualisez vos stocks en temps réel.</p>
        </div>

        <div class="bg-white p-8 rounded-3xl shadow hover:shadow-xl transition">
            <h3 class="text-xl font-bold mb-4">⚠️ Alertes</h3>
            <p>Anticipez les ruptures de stock.</p>
        </div>

    </div>
</section>

<!-- CTA -->
<section class="py-20 text-center">
    <h2 class="text-3xl font-bold mb-6">
        Prêt à optimiser votre gestion ?
    </h2>

    <a href="/register"
       class="bg-green-600 text-white px-8 py-4 rounded-xl shadow hover:bg-green-700 transition">
        Créer un compte
    </a>
</section>

@endsection