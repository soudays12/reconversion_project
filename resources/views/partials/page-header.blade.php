{{--
    Partial : page-header
    Variables :
      $eyebrow  (optionnel) — petit texte au-dessus du titre
      $title    — titre principal
      $subtitle (optionnel) — sous-titre
      $bg       (optionnel) — URL image de fond (défaut: image corporate)
      $breadcrumbs — tableau de ['label','route','params'(opt)] — dernier = page courante
--}}
@php
    $heroBg = $bg ?? 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=1200&q=70';
@endphp

{{-- Messages flash --}}
@if(session('success') || session('error') || $errors->any())
<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-6">
    @if(session('success'))
    <div class="flex items-start gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-5 py-4 mb-3 shadow-sm">
        <i class="fas fa-check-circle text-emerald-500 text-lg mt-0.5 flex-shrink-0"></i>
        <span class="text-sm font-medium flex-1">{{ session('success') }}</span>
        <button onclick="this.closest('div').remove()" class="text-emerald-400 hover:text-emerald-600 ml-2">&times;</button>
    </div>
    @endif
    @if(session('error'))
    <div class="flex items-start gap-3 bg-red-50 border border-red-200 text-red-800 rounded-xl px-5 py-4 mb-3 shadow-sm">
        <i class="fas fa-exclamation-circle text-red-500 text-lg mt-0.5 flex-shrink-0"></i>
        <span class="text-sm font-medium flex-1">{{ session('error') }}</span>
        <button onclick="this.closest('div').remove()" class="text-red-400 hover:text-red-600 ml-2">&times;</button>
    </div>
    @endif
    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl px-5 py-4 mb-3 shadow-sm">
        <div class="flex items-center gap-2 mb-2">
            <i class="fas fa-exclamation-triangle text-red-500"></i>
            <span class="text-sm font-semibold">Veuillez corriger les erreurs suivantes :</span>
        </div>
        <ul class="list-disc list-inside text-sm space-y-0.5">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
</div>
@endif

{{-- Page header --}}
<section class="relative py-20 overflow-hidden">
    <div class="absolute inset-0">
        <img src="{{ $heroBg }}" alt="" class="w-full h-full object-cover">
        <div class="absolute inset-0" style="background:linear-gradient(135deg,rgba(7,15,31,.85) 0%,rgba(15,45,94,.75) 100%)"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">
        @if(!empty($eyebrow))
        <span class="text-amber-400 text-xs font-bold uppercase tracking-widest">{{ $eyebrow }}</span>
        @endif
        <h1 class="text-3xl lg:text-4xl font-extrabold text-white mt-2">{{ $title }}</h1>
        @if(!empty($subtitle))
        <p class="text-slate-300 mt-2 max-w-xl text-base">{{ $subtitle }}</p>
        @endif
        {{-- Fil d'Ariane --}}
        @if(!empty($breadcrumbs))
        <nav class="flex items-center gap-2 mt-5 text-sm" aria-label="Fil d'Ariane">
            <a href="{{ route('home') }}" class="text-slate-400 hover:text-white transition flex items-center gap-1">
                <i class="fas fa-home text-xs"></i> Accueil
            </a>
            @foreach($breadcrumbs as $crumb)
                <i class="fas fa-chevron-right text-slate-600 text-xs"></i>
                @if(!$loop->last && !empty($crumb['route']))
                    <a href="{{ route($crumb['route'], $crumb['params'] ?? []) }}"
                       class="text-slate-400 hover:text-white transition">{{ $crumb['label'] }}</a>
                @else
                    <span class="text-amber-400 font-medium">{{ $crumb['label'] }}</span>
                @endif
            @endforeach
        </nav>
        @endif
    </div>
</section>
