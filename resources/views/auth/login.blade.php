@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-green-500 to-teal-500">
    <div class="bg-white rounded-3xl shadow-2xl flex overflow-hidden max-w-4xl w-full">
        <div class="hidden md:block md:w-1/2 bg-green-600 text-white p-10">
            <h2 class="text-3xl font-bold mb-4">Bienvenue 👋</h2>
            <p>Connectez-vous pour gérer vos stocks efficacement.</p>
        </div>

        <div class="w-full md:w-1/2 p-10">
            <h2 class="text-2xl font-bold mb-6 text-center">Connexion</h2>
            <form method="POST" action="/login">
                @csrf
                <input type="email" name="email" placeholder="Email" class="w-full mb-4 p-3 border rounded-xl focus:ring-2 focus:ring-green-500" required>
                <input type="password" name="password" placeholder="Mot de passe" class="w-full mb-6 p-3 border rounded-xl focus:ring-2 focus:ring-green-500" required>
                <button class="w-full bg-green-600 text-white py-3 rounded-xl hover:bg-green-700 transition">Se connecter</button>
            </form>
        </div>
    </div>
</div>
@endsection
