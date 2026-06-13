@extends('layout')
@section('title', 'Formations')

@section('content')

@include('partials.page-header', [
    'eyebrow'     => 'Catalogue',
    'title'       => 'Nos Formations',
    'subtitle'    => 'Des programmes adaptés à votre projet de reconversion professionnelle.',
    'breadcrumbs' => [['label' => 'Formations']],
])

@php
$courseImgs = [
    'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=600&q=75',
    'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=75',
    'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=600&q=75',
    'https://images.unsplash.com/photo-1542744094-3a31f272c490?w=600&q=75',
    'https://images.unsplash.com/photo-1560472355-536de3962603?w=600&q=75',
    'https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&q=75',
];
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

        {{-- Sidebar --}}
        <div class="md:col-span-1">
            <div class="card p-6 sticky top-24">
                <h3 class="font-bold text-slate-800 mb-5">Filtrer</h3>
                <form method="GET" class="space-y-6">
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Catégorie</p>
                        @foreach(['' => 'Toutes','Bilan' => 'Bilan','Reconversion' => 'Reconversion','Développement' => 'Développement','Coaching' => 'Coaching'] as $val => $label)
                        <label class="flex items-center gap-2 py-1.5 cursor-pointer">
                            <input type="radio" name="category" value="{{ $val }}" class="accent-amber-500"
                                {{ request('category', '') == $val ? 'checked' : '' }}>
                            <span class="text-sm text-slate-600">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Niveau</p>
                        @foreach(['' => 'Tous','débutant' => 'Débutant','intermédiaire' => 'Intermédiaire','avancé' => 'Avancé'] as $val => $label)
                        <label class="flex items-center gap-2 py-1.5 cursor-pointer">
                            <input type="radio" name="level" value="{{ $val }}" class="accent-amber-500"
                                {{ request('level', '') == $val ? 'checked' : '' }}>
                            <span class="text-sm text-slate-600">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                    <button type="submit" class="btn-primary w-full justify-center text-sm py-2.5">Appliquer</button>
                </form>
            </div>
        </div>

        {{-- Grid --}}
        <div class="md:col-span-3">
            @if(session('success'))
            <div class="flex items-start gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-5 py-4 mb-6 shadow-sm">
                <i class="fas fa-check-circle text-emerald-500 text-lg mt-0.5"></i>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
            @endif

            @if($courses->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($courses as $i => $course)
                <div class="card overflow-hidden group">
                    <div class="relative overflow-hidden" style="height:180px">
                        <img src="{{ $courseImgs[$i % count($courseImgs)] }}" alt="{{ $course->title }}"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
                        <span class="badge bg-amber-400 text-blue-900 absolute bottom-3 left-3">{{ $course->category }}</span>
                        <span class="badge absolute top-3 right-3 {{ $course->isAvailable() ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                            {{ $course->isAvailable() ? 'Disponible' : 'Complet' }}
                        </span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-slate-800 mb-2 leading-snug">{{ $course->title }}</h3>
                        <p class="text-slate-500 text-sm mb-4 leading-relaxed">{{ Str::limit($course->description, 90) }}</p>
                        <div class="flex items-center justify-between text-xs text-slate-500 border-t pt-3 mb-4">
                            <span class="flex items-center gap-1"><i class="fas fa-clock text-blue-500"></i>{{ $course->duration_hours }}h</span>
                            <span class="flex items-center gap-1"><i class="fas fa-users text-blue-500"></i>{{ $course->current_participants }}/{{ $course->max_participants }}</span>
                            <span class="font-bold text-amber-600">{{ number_format($course->price,0,',',' ') }} XAF</span>
                        </div>
                        <a href="{{ route('courses.show', $course) }}" class="btn-primary w-full justify-center text-sm py-2.5">
                            Voir les détails
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-10">{{ $courses->links() }}</div>
            @else
            <div class="text-center py-16">
                <i class="fas fa-inbox text-6xl text-slate-200 mb-4"></i>
                <p class="text-slate-500">Aucune formation trouvée.</p>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection
