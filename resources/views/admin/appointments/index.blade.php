@extends('admin.layout')
@section('title', 'Rendez-vous')

@section('content')
<div class="bg-white rounded-xl shadow">
    <div class="px-6 py-4 border-b flex justify-between items-center">
        <h2 class="font-bold text-gray-700">Liste des rendez-vous</h2>
        <form method="GET" class="flex space-x-2">
            <select name="status" onchange="this.form.submit()" class="border rounded px-3 py-2 text-sm">
                <option value="">Tous les statuts</option>
                @foreach(['pending','confirmed','completed','cancelled'] as $s)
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
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Service</th>
                    <th class="px-6 py-3 text-left">Date</th>
                    <th class="px-6 py-3 text-left">Statut</th>
                    <th class="px-6 py-3 text-left">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($appointments as $a)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">{{ $a->full_name }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $a->email }}</td>
                    <td class="px-6 py-4">{{ $a->service_type }}</td>
                    <td class="px-6 py-4">{{ $a->appointment_date?->format('d/m/Y') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs
                            {{ $a->status === 'confirmed' ? 'bg-green-100 text-green-700' :
                              ($a->status === 'pending' ? 'bg-yellow-100 text-yellow-700' :
                              ($a->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600')) }}">
                            {{ $a->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.appointments.show', $a) }}" class="text-blue-600 hover:underline">Voir</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">Aucun rendez-vous.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4">{{ $appointments->links() }}</div>
</div>
@endsection
