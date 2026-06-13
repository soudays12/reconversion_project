@extends('layout')
@section('title', 'Services - ' . $category)

@section('content')

@include('partials.page-header', [
    'eyebrow'     => 'Nos services',
    'title'       => $category,
    'subtitle'    => 'Découvrez nos services de ' . strtolower($category) . ' professionnelle.',
    'breadcrumbs' => [
        ['label' => 'Services', 'route' => 'services.index'],
        ['label' => $category],
    ],
])

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
    @if($services->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $service)
            <div class="card p-6 group">
                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center mb-4">
                    <i class="fas {{ $service->icon ?? 'fa-briefcase' }} text-blue-600 text-lg"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-lg mb-2">{{ $service->name }}</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-4">{{ $service->description }}</p>
                <a href="{{ route('services.show', $service) }}"
                   class="text-sm font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-1.5 group-hover:gap-2.5 transition-all">
                    Découvrir <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-16">
            <i class="fas fa-inbox text-6xl text-slate-200 mb-4"></i>
            <p class="text-slate-500">Aucun service disponible dans cette catégorie.</p>
        </div>
    @endif
</div>

@endsection
