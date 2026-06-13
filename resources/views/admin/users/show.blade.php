@extends('admin.layout')
@section('title', 'Profil utilisateur')

@section('content')
<div class="max-w-4xl">
    <a href="{{ route('admin.users') }}" class="text-blue-600 hover:underline text-sm mb-6 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Retour
    </a>

    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <div class="flex items-center space-x-4 mb-4">
            <div class="bg-gray-200 rounded-full w-14 h-14 flex items-center justify-center text-2xl font-bold text-gray-600">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-gray-500 text-sm">{{ $user->email }}</p>
                <span class="px-2 py-1 rounded-full text-xs {{ $user->is_admin ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-600' }}">
                    {{ $user->is_admin ? 'Admin' : 'Utilisateur' }}
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow">
            <div class="px-6 py-4 border-b font-bold text-gray-700">Inscriptions ({{ $user->enrollments->count() }})</div>
            <div class="divide-y">
                @forelse($user->enrollments as $e)
                <div class="px-6 py-3">
                    <p class="font-medium text-sm">{{ $e->course->title ?? '—' }}</p>
                    <p class="text-xs text-gray-500">{{ $e->status }} — {{ number_format($e->paid_amount, 0, ',', ' ') }} XAF payés</p>
                </div>
                @empty
                <p class="px-6 py-4 text-gray-400 text-sm">Aucune inscription.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl shadow">
            <div class="px-6 py-4 border-b font-bold text-gray-700">Rendez-vous ({{ $user->appointments->count() }})</div>
            <div class="divide-y">
                @forelse($user->appointments as $a)
                <div class="px-6 py-3">
                    <p class="font-medium text-sm">{{ $a->service_type }}</p>
                    <p class="text-xs text-gray-500">{{ $a->appointment_date?->format('d/m/Y') }} — {{ $a->status }}</p>
                </div>
                @empty
                <p class="px-6 py-4 text-gray-400 text-sm">Aucun rendez-vous.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
