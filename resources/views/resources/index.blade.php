@extends('layout')
@section('title', 'Ressources')

@section('content')

@include('partials.page-header', [
    'eyebrow'     => 'Bibliothèque',
    'title'       => 'Ressources & Contenus',
    'subtitle'    => 'Guides, articles, modèles et outils pour votre reconversion.',
    'breadcrumbs' => [['label' => 'Ressources']],
])

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

        {{-- Sidebar --}}
        <div class="md:col-span-1">
            <div class="card p-6 sticky top-24">
                <h3 class="font-bold text-slate-800 mb-5">Filtrer</h3>
                <form method="GET" class="space-y-6">
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Type</p>
                        @foreach(['' => 'Tous','article' => 'Articles','guide' => 'Guides','template' => 'Modèles','ebook' => 'E-books'] as $val => $label)
                        <label class="flex items-center gap-2 py-1.5 cursor-pointer">
                            <input type="radio" name="type" value="{{ $val }}" class="accent-amber-500"
                                {{ request('type', '') == $val ? 'checked' : '' }}>
                            <span class="text-sm text-slate-600">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Catégorie</p>
                        @foreach(['' => 'Toutes','Reconversion' => 'Reconversion','Transition' => 'Transition','Développement' => 'Développement'] as $val => $label)
                        <label class="flex items-center gap-2 py-1.5 cursor-pointer">
                            <input type="radio" name="category" value="{{ $val }}" class="accent-amber-500"
                                {{ request('category', '') == $val ? 'checked' : '' }}>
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
            @if($resources->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($resources as $resource)
                @php
                    $types = ['guide'=>['#EFF6FF','#2563EB','fa-book'],'template'=>['#F0FDF4','#16A34A','fa-file-alt'],'article'=>['#FFF7ED','#EA580C','fa-newspaper'],'ebook'=>['#FAF5FF','#9333EA','fa-tablet-alt']];
                    [$bg,$color,$icon] = $types[$resource->type] ?? ['#F8FAFC','#64748B','fa-file'];
                @endphp
                <div class="card p-6 group">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl flex-shrink-0 flex items-center justify-center" style="background:{{ $bg }}">
                            <i class="fas {{ $icon }} text-lg" style="color:{{ $color }}"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap gap-1.5 mb-2">
                                <span class="badge text-xs" style="background:{{ $bg }};color:{{ $color }}">{{ $resource->type }}</span>
                                @if($resource->is_free)<span class="badge bg-green-100 text-green-700 text-xs">Gratuit</span>@endif
                            </div>
                            <h3 class="font-semibold text-slate-800 text-sm leading-snug mb-1.5">{{ $resource->title }}</h3>
                            <p class="text-slate-500 text-xs leading-relaxed mb-3">{{ Str::limit($resource->description, 90) }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-slate-400 flex items-center gap-1">
                                    <i class="fas fa-download"></i>{{ $resource->download_count }}
                                </span>
                                <a href="{{ route('resources.show', $resource) }}"
                                   class="text-xs font-bold flex items-center gap-1.5 group-hover:gap-2 transition-all" style="color:{{ $color }}">
                                    Accéder <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-10">{{ $resources->links() }}</div>
            @else
            <div class="text-center py-16">
                <i class="fas fa-inbox text-6xl text-slate-200 mb-4"></i>
                <p class="text-slate-500">Aucune ressource trouvée.</p>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection
