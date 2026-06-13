@extends('layout')

@section('title', 'Confirmer le mot de passe')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full bg-white rounded-lg shadow-lg p-8">
        <h2 class="text-2xl font-bold mb-4" style="color:#1a2a4a">Confirmez votre mot de passe</h2>
        <p class="text-gray-600 mb-6">Zone sécurisée. Veuillez confirmer votre mot de passe pour continuer.</p>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                <input type="password" name="password" required autofocus
                    class="w-full border border-gray-300 rounded px-3 py-2 @error('password') border-red-500 @enderror">
                @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full btn-primary py-3 rounded font-semibold">Confirmer</button>
        </form>
    </div>
</div>
@endsection
