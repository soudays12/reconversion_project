@extends('admin.layout')
@section('title', 'Inscriptions')

@section('content')
<div class="bg-white rounded-xl shadow">
    <div class="px-6 py-4 border-b flex justify-between items-center">
        <h2 class="font-bold text-gray-700">Liste des inscriptions</h2>
        <form method="GET" class="flex space-x-2">
            <select name="status" onchange="this.form.submit()" class="border rounded px-3 py-2 text-sm">
                <option value="">Tous les statuts</option>
                @foreach(['pending','enrolled','attended','completed','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Nom</th>
                    <th class="px-6 py-3 text-left">Formation</th>
                    <th class="px-6 py-3 text-left">Statut</th>
                    <th class="px-6 py-3 text-left">Paiement</th>
                    <th class="px-6 py-3 text-left">Montant payé</th>
                    <th class="px-6 py-3 text-left">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($enrollments as $e)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">{{ $e->full_name }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $e->course->title ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs
                            {{ $e->status === 'completed' ? 'bg-green-100 text-green-700' :
                              ($e->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700') }}">
                            {{ $e->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs
                            {{ $e->payment_status === 'completed' ? 'bg-green-100 text-green-700' :
                              ($e->payment_status === 'partial' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ $e->payment_status }}
                        </span>
                    </td>
                    <td class="px-6 py-4">{{ number_format($e->paid_amount, 0, ',', ' ') }} XAF</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.enrollments.show', $e) }}" class="text-blue-600 hover:underline">Voir</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">Aucune inscription.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4">{{ $enrollments->links() }}</div>
</div>
@endsection
