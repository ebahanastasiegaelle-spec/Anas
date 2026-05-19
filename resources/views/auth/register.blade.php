@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-emerald-500 to-green-700">
    <div class="bg-white rounded-3xl shadow-2xl flex overflow-hidden max-w-4xl w-full">
        <div class="hidden md:block md:w-1/2 bg-green-700 text-white p-10">
            <h2 class="text-3xl font-bold mb-4">Créer un compte 🚀</h2>
            <p>Rejoignez une plateforme moderne de gestion de stock.</p>
        </div>

        <div class="w-full md:w-1/2 p-10">
            <h2 class="text-2xl font-bold mb-6 text-center">Inscription</h2>
            <form method="POST" action="/register">
                @csrf
                <input type="text" name="name" placeholder="Nom" class="w-full mb-4 p-3 border rounded-xl" required>
                <input type="email" name="email" placeholder="Email" class="w-full mb-4 p-3 border rounded-xl" required>
                <input type="password" name="password" placeholder="Mot de passe" class="w-full mb-4 p-3 border rounded-xl" required>
                <input type="password" name="password_confirmation" placeholder="Confirmer mot de passe" class="w-full mb-6 p-3 border rounded-xl" required>
                <button class="w-full bg-green-700 text-white py-3 rounded-xl hover:bg-green-800 transition">S'inscrire</button>
            </form>
        </div>
    </div>
</div>
@endsection
