@extends('layout')

@section('title', 'Vérification email')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full bg-white rounded-lg shadow-lg p-8 text-center">
        <i class="fas fa-envelope-open-text text-5xl mb-4" style="color:#d4af37"></i>
        <h2 class="text-2xl font-bold mb-4" style="color:#1a2a4a">Vérifiez votre email</h2>
        <p class="text-gray-600 mb-6">Un lien de vérification a été envoyé à votre adresse email.</p>

        @if (session('status') == 'verification-link-sent')
            <div class="bg-green-50 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">Un nouveau lien a été envoyé.</div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="mb-4">
            @csrf
            <button type="submit" class="btn-primary py-2 px-6 rounded">Renvoyer le lien</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-gray-500 hover:underline">Se déconnecter</button>
        </form>
    </div>
</div>
@endsection
