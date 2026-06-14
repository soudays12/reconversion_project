@extends('layout')
@section('title', 'Comment ça marche')

@section('extra-styles')
<style>
    .step-line { position:relative; }
    .step-line::before {
        content:''; position:absolute; left:2.25rem; top:4.5rem;
        width:2px; height:calc(100% - 1rem);
        background: linear-gradient(to bottom, #F59E0B, transparent);
    }
    .step-line:last-child::before { display:none; }

    .timeline-num {
        width:4.5rem; height:4.5rem; border-radius:50%;
        background:linear-gradient(135deg,#F59E0B,#D97706);
        color:#0F2D5E; font-weight:900; font-size:1.3rem;
        display:flex; align-items:center; justify-content:center;
        flex-shrink:0; box-shadow: 0 8px 24px rgba(245,158,11,.35);
        position:relative; z-index:1;
    }
    .process-card {
        background:#fff; border-radius:1rem;
        border:1px solid #e2e8f0;
        transition:all .3s;
    }
    .process-card:hover { border-color:#F59E0B; box-shadow:0 12px 32px rgba(245,158,11,.12); transform:translateY(-3px); }
</style>
@endsection

@section('content')

{{-- Hero --}}
<section class="bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 py-20 text-center">
    <div class="max-w-3xl mx-auto px-4">
        <p class="eyebrow mb-3">Mode d'emploi</p>
        <h1 class="text-4xl md:text-5xl font-black text-white mb-4">Comment <span class="gradient-text">ça marche</span> ?</h1>
        <p class="text-slate-400 text-lg leading-relaxed">De votre première visite à votre reconversion réussie — voici chaque étape expliquée simplement.</p>
    </div>
</section>

{{-- Stats réelles --}}
<section class="bg-white border-b border-slate-100">
    <div class="max-w-5xl mx-auto px-4 py-10 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        <div>
            <div class="stat-num text-blue-900">{{ $stats['courses'] }}</div>
            <p class="text-slate-500 text-sm mt-1">Formations disponibles</p>
        </div>
        <div>
            <div class="stat-num text-amber-500">{{ $stats['services'] }}</div>
            <p class="text-slate-500 text-sm mt-1">Services proposés</p>
        </div>
        <div>
            <div class="stat-num text-emerald-600">{{ $stats['enrollments'] }}</div>
            <p class="text-slate-500 text-sm mt-1">Inscriptions enregistrées</p>
        </div>
        <div>
            <div class="stat-num text-purple-600">{{ $stats['resources'] }}</div>
            <p class="text-slate-500 text-sm mt-1">Ressources disponibles</p>
        </div>
    </div>
</section>

{{-- Parcours utilisateur --}}
<section class="max-w-4xl mx-auto px-4 py-20">
    <div class="text-center mb-14">
        <p class="eyebrow mb-2">Parcours utilisateur</p>
        <h2 class="section-title mb-3">Votre chemin vers la reconversion</h2>
        <div class="divider mx-auto"></div>
    </div>

    <div class="space-y-6">

        @php
        $steps = [
            [
                'num'   => '1',
                'icon'  => 'fa-search',
                'title' => 'Découvrez la plateforme',
                'color' => 'bg-blue-50 text-blue-600',
                'desc'  => 'Visitez la page d\'accueil pour explorer les services, formations et ressources disponibles. Aucun compte n\'est nécessaire pour cette étape.',
                'tips'  => ['Consultez les 4 catégories de services', 'Parcourez le catalogue des formations', 'Téléchargez des ressources gratuites'],
            ],
            [
                'num'   => '2',
                'icon'  => 'fa-calendar-check',
                'title' => 'Prenez un rendez-vous de découverte',
                'color' => 'bg-amber-50 text-amber-600',
                'desc'  => 'Le premier rendez-vous est gratuit. Un conseiller analyse votre situation professionnelle et vous oriente vers le parcours le plus adapté.',
                'tips'  => ['Allez sur /rendez-vous', 'Choisissez une date et un type de service', 'Recevez une confirmation par email'],
            ],
            [
                'num'   => '3',
                'icon'  => 'fa-user-plus',
                'title' => 'Créez votre compte',
                'color' => 'bg-emerald-50 text-emerald-600',
                'desc'  => 'Créez un compte gratuit pour accéder à toutes les fonctionnalités : inscription aux formations, suivi des inscriptions et accès aux ressources premium.',
                'tips'  => ['Cliquez sur "S\'inscrire"', 'Entrez votre nom, email et mot de passe', 'Accès immédiat à votre espace personnel'],
            ],
            [
                'num'   => '4',
                'icon'  => 'fa-graduation-cap',
                'title' => 'Inscrivez-vous à une formation',
                'color' => 'bg-purple-50 text-purple-600',
                'desc'  => 'Choisissez une formation adaptée à votre projet de reconversion. Remplissez le formulaire d\'inscription. Notre équipe vous contacte pour confirmer et organiser le paiement.',
                'tips'  => ['Filtrez par catégorie ou niveau', 'Vérifiez les dates et le format (présentiel/en ligne)', 'Suivez le statut dans "Mes formations"'],
            ],
            [
                'num'   => '5',
                'icon'  => 'fa-rocket',
                'title' => 'Participez et progressez',
                'color' => 'bg-rose-50 text-rose-600',
                'desc'  => 'Participez à vos formations, consultez les ressources disponibles sur la plateforme et suivez votre progression. Notre équipe reste disponible pour vous accompagner.',
                'tips'  => ['Accédez aux supports de formation', 'Téléchargez guides et templates', 'Contactez votre conseiller à tout moment'],
            ],
        ];
        @endphp

        @foreach($steps as $step)
        <div class="step-line flex items-start gap-5">
            <div class="timeline-num">{{ $step['num'] }}</div>
            <div class="process-card flex-1 p-6">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl {{ $step['color'] }} flex items-center justify-center flex-shrink-0">
                        <i class="fas {{ $step['icon'] }}"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-slate-800 text-lg mb-1">{{ $step['title'] }}</h3>
                        <p class="text-slate-500 text-sm leading-relaxed mb-3">{{ $step['desc'] }}</p>
                        <ul class="space-y-1">
                            @foreach($step['tips'] as $tip)
                            <li class="flex items-center gap-2 text-xs text-slate-500">
                                <i class="fas fa-check text-amber-500"></i>{{ $tip }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

    </div>
</section>

{{-- Les 3 types d'actions --}}
<section class="bg-slate-50 py-20">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-14">
            <p class="eyebrow mb-2">Ce que vous pouvez faire</p>
            <h2 class="section-title mb-3">3 façons d'utiliser la plateforme</h2>
            <div class="divider mx-auto"></div>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            {{-- RDV --}}
            <div class="card p-8 text-center">
                <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <i class="fas fa-calendar-alt text-amber-500 text-2xl"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-xl mb-3">Prendre un RDV</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-5">Réservez une consultation avec un conseiller. Simple, rapide, sans compte requis.</p>
                <div class="space-y-2 text-left mb-6">
                    @foreach(['Rendez-vous en ligne','Premier RDV gratuit','Confirmation par email','Sans compte requis'] as $f)
                    <div class="flex items-center gap-2 text-sm text-slate-600">
                        <i class="fas fa-check-circle text-emerald-500 text-xs"></i>{{ $f }}
                    </div>
                    @endforeach
                </div>
                <a href="{{ route('appointments.create') }}" class="btn-primary w-full justify-center text-sm">
                    <i class="fas fa-calendar-plus mr-2"></i>Prendre un RDV
                </a>
            </div>

            {{-- Formation --}}
            <div class="card p-8 text-center border-2 border-amber-400 relative">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2">
                    <span class="badge bg-amber-400 text-blue-900">Le plus populaire</span>
                </div>
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <i class="fas fa-graduation-cap text-blue-600 text-2xl"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-xl mb-3">S'inscrire à une formation</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-5">Rejoignez une de nos formations et développez vos compétences avec nos experts.</p>
                <div class="space-y-2 text-left mb-6">
                    @foreach(['Compte requis','3 formats disponibles','Suivi en temps réel','Attestation de participation'] as $f)
                    <div class="flex items-center gap-2 text-sm text-slate-600">
                        <i class="fas fa-check-circle text-emerald-500 text-xs"></i>{{ $f }}
                    </div>
                    @endforeach
                </div>
                <a href="{{ route('courses.index') }}" class="btn-primary w-full justify-center text-sm">
                    <i class="fas fa-search mr-2"></i>Voir les formations
                </a>
            </div>

            {{-- Ressources --}}
            <div class="card p-8 text-center">
                <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <i class="fas fa-book-open text-emerald-500 text-2xl"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-xl mb-3">Accéder aux ressources</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-5">Téléchargez guides, templates et articles pour préparer votre reconversion à votre rythme.</p>
                <div class="space-y-2 text-left mb-6">
                    @foreach(['Guides pratiques gratuits','Templates prêts à l\'emploi','Articles d\'experts','E-books complets'] as $f)
                    <div class="flex items-center gap-2 text-sm text-slate-600">
                        <i class="fas fa-check-circle text-emerald-500 text-xs"></i>{{ $f }}
                    </div>
                    @endforeach
                </div>
                <a href="{{ route('resources.index') }}" class="btn-dark w-full justify-center text-sm">
                    <i class="fas fa-download mr-2"></i>Voir les ressources
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Interface Admin --}}
<section class="max-w-4xl mx-auto px-4 py-20">
    <div class="text-center mb-14">
        <p class="eyebrow mb-2">Pour les administrateurs</p>
        <h2 class="section-title mb-3">Le panneau d'administration</h2>
        <div class="divider mx-auto"></div>
        <p class="section-sub mt-4 max-w-2xl mx-auto">Accessible uniquement aux comptes admins sur <code class="bg-slate-100 px-2 py-0.5 rounded text-sm">/admin</code></p>
    </div>

    <div class="grid md:grid-cols-2 gap-5">
        @php
        $adminFeatures = [
            ['icon'=>'fa-tachometer-alt','color'=>'text-blue-500 bg-blue-50','title'=>'Tableau de bord','desc'=>'Vue d\'ensemble en temps réel : utilisateurs, RDV, inscriptions, revenus encaissés.'],
            ['icon'=>'fa-calendar-check','color'=>'text-amber-500 bg-amber-50','title'=>'Gestion des RDV','desc'=>'Confirmez, annulez ou marquez les rendez-vous comme terminés. Ajoutez des notes internes.'],
            ['icon'=>'fa-user-graduate','color'=>'text-emerald-500 bg-emerald-50','title'=>'Gestion des inscriptions','desc'=>'Suivez chaque inscription, mettez à jour le statut et enregistrez les paiements reçus.'],
            ['icon'=>'fa-book','color'=>'text-purple-500 bg-purple-50','title'=>'Gestion des formations','desc'=>'Créez, modifiez et supprimez des formations. Suivez le taux de remplissage en temps réel.'],
            ['icon'=>'fa-briefcase','color'=>'text-rose-500 bg-rose-50','title'=>'Gestion des services','desc'=>'Activez/désactivez des services, modifiez leurs descriptions et catégories.'],
            ['icon'=>'fa-users','color'=>'text-indigo-500 bg-indigo-50','title'=>'Gestion des utilisateurs','desc'=>'Consultez tous les utilisateurs, leur historique d\'inscriptions et leurs rendez-vous.'],
        ];
        @endphp
        @foreach($adminFeatures as $f)
        <div class="flex items-start gap-4 p-5 process-card">
            <div class="w-11 h-11 rounded-xl {{ $f['color'] }} flex items-center justify-center flex-shrink-0">
                <i class="fas {{ $f['icon'] }}"></i>
            </div>
            <div>
                <h4 class="font-bold text-slate-800 mb-1">{{ $f['title'] }}</h4>
                <p class="text-slate-500 text-sm leading-relaxed">{{ $f['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    @auth
        @if(auth()->user()->is_admin)
        <div class="mt-10 text-center">
            <a href="{{ route('admin.dashboard') }}" class="btn-primary">
                <i class="fas fa-tachometer-alt mr-2"></i>Accéder au tableau de bord
            </a>
        </div>
        @endif
    @endauth
</section>

{{-- CTA final --}}
<section class="bg-gradient-to-r from-blue-900 to-slate-900 py-16 text-center">
    <div class="max-w-2xl mx-auto px-4">
        <h2 class="text-3xl font-black text-white mb-4">Prêt à commencer ?</h2>
        <p class="text-slate-400 mb-8">Votre reconversion professionnelle commence par un premier pas. Prenez rendez-vous ou explorez nos formations dès maintenant.</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('appointments.create') }}" class="btn-primary">
                <i class="fas fa-calendar-alt mr-2"></i>Prendre un RDV gratuit
            </a>
            <a href="{{ route('courses.index') }}" class="btn-outline">
                <i class="fas fa-graduation-cap mr-2"></i>Voir les formations
            </a>
        </div>
    </div>
</section>

@endsection
