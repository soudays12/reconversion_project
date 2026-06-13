@extends('layout')
@section('title', 'À Propos')

@section('content')

@include('partials.page-header', [
    'eyebrow'     => 'Qui sommes-nous',
    'title'       => 'À Propos de Nous',
    'subtitle'    => 'Votre partenaire de confiance pour la reconversion professionnelle.',
    'breadcrumbs' => [['label' => 'À propos']],
])

{{-- Mission --}}
<section class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <span class="section-eyebrow">Notre raison d'être</span>
                <h2 class="section-title">Notre Mission</h2>
                <div class="divider mt-4 mb-6"></div>
                <p class="text-slate-600 leading-relaxed mb-4">
                    Nous accompagnons les professionnels camerounais dans leur reconversion en offrant des services
                    complets et adaptés à leur contexte spécifique.
                </p>
                <p class="text-slate-600 leading-relaxed mb-6">
                    Notre approche combine diagnostic personnalisé, formation spécialisée, accompagnement régulier
                    et placement professionnel pour garantir une transition réussie.
                </p>
                <div class="space-y-3">
                    @foreach(['Accompagnement personnalisé de A à Z', 'Formateurs certifiés et expérimentés', 'Réseau de partenaires employeurs', 'Suivi post-reconversion inclus'] as $item)
                    <div class="flex items-center space-x-3">
                        <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check text-green-600 text-xs"></i>
                        </div>
                        <span class="text-slate-700 text-sm">{{ $item }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl p-10 flex flex-col items-center justify-center min-h-80">
                <div class="w-24 h-24 bg-white rounded-2xl shadow-lg flex items-center justify-center mb-6">
                    <i class="fas fa-graduation-cap text-blue-900 text-4xl"></i>
                </div>
                <p class="text-slate-600 text-center font-medium">Reconversion Pro</p>
                <p class="text-slate-400 text-sm text-center mt-1">Experts en reconversion professionnelle au Cameroun</p>
            </div>
        </div>
    </div>
</section>

{{-- Stats --}}
<section class="py-16 bg-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            @foreach([['500+','Personnes accompagnées'],['50+','Formations disponibles'],['85%','Taux de satisfaction'],['10+','Années d\'expérience']] as [$val,$label])
            <div>
                <p class="text-4xl font-extrabold text-amber-400">{{ $val }}</p>
                <p class="text-slate-400 text-sm mt-2">{{ $label }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Valeurs --}}
<section class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-14">
            <span class="section-eyebrow">Ce qui nous guide</span>
            <h2 class="section-title">Nos Valeurs</h2>
            <div class="divider mx-auto mt-4"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['fa-heart','#FFF1F2','#E11D48','Engagement','Nous nous engageons pleinement pour votre succès et votre développement professionnel.'],
                ['fa-lightbulb','#FFFBEB','#D97706','Innovation','Nous utilisons les meilleures pratiques et outils modernes de reconversion.'],
                ['fa-hands-helping','#EFF6FF','#2563EB','Collaboration','Nous travaillons avec nos partenaires pour vous offrir les meilleures solutions.'],
            ] as [$icon,$bg,$color,$title,$desc])
            <div class="card p-8 text-center">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5" style="background:{{ $bg }}">
                    <i class="fas {{ $icon }} text-2xl" style="color:{{ $color }}"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-lg mb-3">{{ $title }}</h3>
                <p class="text-slate-500 text-sm leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
{{-- (Le CTA global est dans le layout, pas besoin de le répéter ici) --}}

@endsection
