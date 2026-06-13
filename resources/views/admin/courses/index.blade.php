@extends('admin.layout')
@section('title', 'Formations')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="px-5 py-4 border-b flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h2 class="font-bold text-slate-700">Formations ({{ $courses->total() }})</h2>
        <a href="{{ route('admin.courses.create') }}"
           class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-slate-900 font-semibold px-4 py-2 rounded-lg text-sm transition">
            <i class="fas fa-plus"></i> Nouvelle formation
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3 text-left">Titre</th>
                    <th class="px-5 py-3 text-left hidden md:table-cell">Catégorie</th>
                    <th class="px-5 py-3 text-left hidden lg:table-cell">Prix</th>
                    <th class="px-5 py-3 text-left hidden lg:table-cell">Places</th>
                    <th class="px-5 py-3 text-left hidden md:table-cell">Statut</th>
                    <th class="px-5 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($courses as $course)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3 font-medium text-slate-800">
                        {{ Str::limit($course->title, 40) }}
                        <p class="text-xs text-slate-400 md:hidden">{{ $course->category }}</p>
                    </td>
                    <td class="px-5 py-3 text-slate-500 hidden md:table-cell">{{ $course->category }}</td>
                    <td class="px-5 py-3 hidden lg:table-cell">{{ number_format($course->price,0,',',' ') }} XAF</td>
                    <td class="px-5 py-3 hidden lg:table-cell">{{ $course->current_participants }}/{{ $course->max_participants }}</td>
                    <td class="px-5 py-3 hidden md:table-cell">
                        <span class="px-2 py-1 rounded-full text-xs {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $course->is_active ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.courses.edit', $course) }}"
                               class="text-blue-600 hover:text-blue-800 text-xs font-semibold">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.courses.destroy', $course) }}"
                                  onsubmit="return confirm('Supprimer cette formation ?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 text-xs">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">
                    Aucune formation. <a href="{{ route('admin.courses.create') }}" class="text-blue-600 hover:underline">En créer une</a>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4">{{ $courses->links() }}</div>
</div>
@endsection
