@extends('layout')

@section('title', 'Mot de passe oublié')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full bg-white rounded-lg shadow-lg p-8">
        <h2 class="text-2xl font-bold mb-4" style="color:#1a2a4a">Mot de passe oublié</h2>
        <p class="text-gray-600 mb-6">Entrez votre email pour recevoir un lien de réinitialisation.</p>

        @if (session('status'))
            <div class="bg-green-50 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full border border-gray-300 rounded px-3 py-2 @error('email') border-red-500 @enderror">
                @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full btn-primary py-3 rounded font-semibold">Envoyer le lien</button>
        </form>
    </div>
</div>
@endsection
