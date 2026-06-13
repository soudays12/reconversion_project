@extends('admin.layout')
@section('title', 'Détail rendez-vous')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.appointments') }}" class="text-blue-600 hover:underline text-sm mb-6 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Retour
    </a>

    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4">{{ $appointment->full_name }}</h2>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><span class="text-gray-500">Email :</span> <span class="font-medium">{{ $appointment->email }}</span></div>
            <div><span class="text-gray-500">Téléphone :</span> <span class="font-medium">{{ $appointment->phone }}</span></div>
            <div><span class="text-gray-500">Ville :</span> <span class="font-medium">{{ $appointment->city }}</span></div>
            <div><span class="text-gray-500">Région :</span> <span class="font-medium">{{ $appointment->region }}</span></div>
            <div><span class="text-gray-500">Service :</span> <span class="font-medium">{{ $appointment->service_type }}</span></div>
            <div><span class="text-gray-500">Date :</span> <span class="font-medium">{{ $appointment->appointment_date?->format('d/m/Y H:i') }}</span></div>
        </div>
        @if($appointment->message)
        <div class="mt-4">
            <p class="text-gray-500 text-sm">Message :</p>
            <p class="mt-1 text-gray-700 bg-gray-50 rounded p-3">{{ $appointment->message }}</p>
        </div>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="font-bold text-gray-700 mb-4">Mettre à jour</h3>
        <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}">
            @csrf @method('PATCH')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                <select name="status" class="w-full border rounded px-3 py-2">
                    @foreach(['pending','confirmed','completed','cancelled'] as $s)
                        <option value="{{ $s }}" {{ $appointment->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes internes</label>
                <textarea name="notes" rows="3" class="w-full border rounded px-3 py-2">{{ $appointment->notes }}</textarea>
            </div>
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-semibold px-6 py-2 rounded">
                Enregistrer
            </button>
        </form>
    </div>
</div>
@endsection
