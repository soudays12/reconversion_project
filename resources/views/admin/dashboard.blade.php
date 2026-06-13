@extends('admin.layout')
@section('title', 'Tableau de bord')

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    <div class="bg-white rounded-xl shadow-sm p-4 sm:p-5 flex items-center gap-4">
        <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <i class="fas fa-users text-blue-600"></i>
        </div>
        <div class="min-w-0">
            <p class="text-slate-500 text-xs truncate">Utilisateurs</p>
            <p class="text-2xl font-bold text-slate-800">{{ $stats['users'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-4 sm:p-5 flex items-center gap-4">
        <div class="w-11 h-11 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <i class="fas fa-calendar-alt text-amber-600"></i>
        </div>
        <div class="min-w-0">
            <p class="text-slate-500 text-xs truncate">Rendez-vous</p>
            <p class="text-2xl font-bold text-slate-800">{{ $stats['appointments'] }}</p>
            <p class="text-xs text-amber-600">{{ $stats['pending_appointments'] }} en attente</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-4 sm:p-5 flex items-center gap-4">
        <div class="w-11 h-11 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <i class="fas fa-user-graduate text-green-600"></i>
        </div>
        <div class="min-w-0">
            <p class="text-slate-500 text-xs truncate">Inscriptions</p>
            <p class="text-2xl font-bold text-slate-800">{{ $stats['enrollments'] }}</p>
            <p class="text-xs text-green-600">{{ $stats['pending_enrollments'] }} en attente</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-4 sm:p-5 flex items-center gap-4">
        <div class="w-11 h-11 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <i class="fas fa-coins text-purple-600"></i>
        </div>
        <div class="min-w-0">
            <p class="text-slate-500 text-xs truncate">Revenus</p>
            <p class="text-lg font-bold text-slate-800">{{ number_format($stats['revenue'], 0, ',', ' ') }}</p>
            <p class="text-xs text-slate-400">XAF</p>
        </div>
    </div>

</div>

{{-- Raccourcis --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['admin.appointments','fa-calendar-check','Gérer RDV','bg-amber-50 text-amber-700 border-amber-200'],
        ['admin.enrollments', 'fa-user-graduate', 'Inscriptions','bg-green-50 text-green-700 border-green-200'],
        ['admin.courses',     'fa-book',          'Formations','bg-blue-50 text-blue-700 border-blue-200'],
        ['admin.users',       'fa-users',         'Utilisateurs','bg-purple-50 text-purple-700 border-purple-200'],
    ] as [$route,$icon,$label,$classes])
    <a href="{{ route($route) }}"
       class="flex items-center gap-3 p-4 rounded-xl border {{ $classes }} hover:shadow-sm transition font-medium text-sm">
        <i class="fas {{ $icon }}"></i>
        <span class="hidden sm:inline">{{ $label }}</span>
    </a>
    @endforeach
</div>

{{-- Tables --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

    {{-- Derniers rendez-vous --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="flex justify-between items-center px-5 py-4 border-b">
            <h2 class="font-bold text-slate-700 text-sm">Derniers rendez-vous</h2>
            <a href="{{ route('admin.appointments') }}" class="text-xs text-blue-600 hover:underline">Voir tout</a>
        </div>
        <div class="divide-y">
            @forelse($latest_appointments as $a)
            <div class="px-5 py-3 flex items-center justify-between gap-3">
                <div class="min-w-0 flex-1">
                    <p class="font-medium text-slate-800 text-sm truncate">{{ $a->full_name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ $a->appointment_date?->format('d/m/Y') }} — {{ $a->service_type }}</p>
                </div>
                <span class="badge flex-shrink-0 text-xs px-2 py-1 rounded-full
                    {{ $a->status === 'confirmed' ? 'bg-green-100 text-green-700' :
                      ($a->status === 'pending'   ? 'bg-amber-100 text-amber-700' :
                      ($a->status === 'cancelled' ? 'bg-red-100 text-red-700'    : 'bg-slate-100 text-slate-600')) }}">
                    {{ $a->status }}
                </span>
            </div>
            @empty
            <div class="px-5 py-8 text-center text-slate-400 text-sm">
                <i class="fas fa-calendar-times text-2xl mb-2 block"></i>
                Aucun rendez-vous.
            </div>
            @endforelse
        </div>
    </div>

    {{-- Dernières inscriptions --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="flex justify-between items-center px-5 py-4 border-b">
            <h2 class="font-bold text-slate-700 text-sm">Dernières inscriptions</h2>
            <a href="{{ route('admin.enrollments') }}" class="text-xs text-blue-600 hover:underline">Voir tout</a>
        </div>
        <div class="divide-y">
            @forelse($latest_enrollments as $e)
            <div class="px-5 py-3 flex items-center justify-between gap-3">
                <div class="min-w-0 flex-1">
                    <p class="font-medium text-slate-800 text-sm truncate">{{ $e->full_name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ $e->course->title ?? '—' }}</p>
                </div>
                <span class="badge flex-shrink-0 text-xs px-2 py-1 rounded-full
                    {{ $e->payment_status === 'completed' ? 'bg-green-100 text-green-700' :
                      ($e->payment_status === 'partial'   ? 'bg-blue-100 text-blue-700'  : 'bg-amber-100 text-amber-700') }}">
                    {{ $e->payment_status }}
                </span>
            </div>
            @empty
            <div class="px-5 py-8 text-center text-slate-400 text-sm">
                <i class="fas fa-user-slash text-2xl mb-2 block"></i>
                Aucune inscription.
            </div>
            @endforelse
        </div>
    </div>

</div>

@endsection
