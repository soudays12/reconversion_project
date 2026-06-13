@extends('admin.layout')
@section('title', 'Détail inscription')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.enrollments') }}" class="text-blue-600 hover:underline text-sm mb-6 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Retour
    </a>

    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4">{{ $enrollment->full_name }}</h2>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><span class="text-gray-500">Email :</span> <span class="font-medium">{{ $enrollment->email }}</span></div>
            <div><span class="text-gray-500">Téléphone :</span> <span class="font-medium">{{ $enrollment->phone }}</span></div>
            <div><span class="text-gray-500">Ville :</span> <span class="font-medium">{{ $enrollment->city }}</span></div>
            <div><span class="text-gray-500">Région :</span> <span class="font-medium">{{ $enrollment->region }}</span></div>
            <div><span class="text-gray-500">Formation :</span> <span class="font-medium">{{ $enrollment->course->title ?? '—' }}</span></div>
            <div><span class="text-gray-500">Prix total :</span> <span class="font-medium">{{ number_format($enrollment->course->price ?? 0, 0, ',', ' ') }} XAF</span></div>
            <div><span class="text-gray-500">Montant payé :</span> <span class="font-medium">{{ number_format($enrollment->paid_amount, 0, ',', ' ') }} XAF</span></div>
            <div><span class="text-gray-500">Reste à payer :</span> <span class="font-medium text-red-600">{{ number_format($enrollment->remaining_amount, 0, ',', ' ') }} XAF</span></div>
        </div>
        @if($enrollment->motivation)
        <div class="mt-4">
            <p class="text-gray-500 text-sm">Motivation :</p>
            <p class="mt-1 text-gray-700 bg-gray-50 rounded p-3">{{ $enrollment->motivation }}</p>
        </div>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="font-bold text-gray-700 mb-4">Mettre à jour</h3>
        <form method="POST" action="{{ route('admin.enrollments.update', $enrollment) }}">
            @csrf @method('PATCH')
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Statut inscription</label>
                    <select name="status" class="w-full border rounded px-3 py-2">
                        @foreach(['pending','enrolled','attended','completed','cancelled'] as $s)
                            <option value="{{ $s }}" {{ $enrollment->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Statut paiement</label>
                    <select name="payment_status" class="w-full border rounded px-3 py-2">
                        @foreach(['pending','partial','completed'] as $s)
                            <option value="{{ $s }}" {{ $enrollment->payment_status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Montant payé (XAF)</label>
                <input type="number" name="paid_amount" value="{{ $enrollment->paid_amount }}" class="w-full border rounded px-3 py-2">
            </div>
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-semibold px-6 py-2 rounded">
                Enregistrer
            </button>
        </form>
    </div>
</div>
@endsection
