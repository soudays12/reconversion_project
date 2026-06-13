@extends('admin.layout')
@section('title', 'Utilisateurs')

@section('content')
<div class="bg-white rounded-xl shadow">
    <div class="px-6 py-4 border-b">
        <h2 class="font-bold text-gray-700">Liste des utilisateurs</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Nom</th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Inscriptions</th>
                    <th class="px-6 py-3 text-left">Rendez-vous</th>
                    <th class="px-6 py-3 text-left">Rôle</th>
                    <th class="px-6 py-3 text-left">Inscrit le</th>
                    <th class="px-6 py-3 text-left">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">{{ $user->name }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $user->email }}</td>
                    <td class="px-6 py-4">{{ $user->enrollments_count }}</td>
                    <td class="px-6 py-4">{{ $user->appointments_count }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs {{ $user->is_admin ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $user->is_admin ? 'Admin' : 'Utilisateur' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $user->created_at->format('d/m/Y') }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.users.show', $user) }}" class="text-blue-600 hover:underline">Voir</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-8 text-center text-gray-400">Aucun utilisateur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4">{{ $users->links() }}</div>
</div>
@endsection
