@extends('layout')
@section('title', 'Nos Services')

@section('content')

@include('partials.page-header', [
    'eyebrow'     => 'Ce que nous proposons',
    'title'       => 'Nos Services',
    'subtitle'    => 'Une approche complète pour accompagner votre reconversion professionnelle.',
    'breadcrumbs' => [['label' => 'Services']],
])

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
    @foreach($servicesByCategory as $category => $items)
        @if($items->count() > 0)
        <div class="mb-16">
            <div class="flex items-center gap-4 mb-8">
                <h2 class="text-2xl font-bold text-slate-800">{{ $category }}</h2>
                <div class="flex-1 h-px bg-amber-400/30"></div>
                <span class="badge bg-amber-100 text-amber-700">{{ $items->count() }} service(s)</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($items as $service)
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
        </div>
        @endif
    @endforeach
</div>

@endsection
