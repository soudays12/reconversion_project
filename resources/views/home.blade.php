@extends('layout')
@section('title', 'Accueil')

@section('extra-styles')
<style>
    .hero-bg {
        min-height: 92vh;
        position: relative;
        overflow: hidden;
    }
    .hero-bg-img {
        position: absolute; inset: 0;
        background-image: url('https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=1600&q=80');
        background-size: cover;
        background-position: center;
        filter: brightness(.35);
    }
    .hero-img-container {
        position: relative;
    }
    .hero-img-container .main-img {
        border-radius: 1.25rem;
        width: 100%;
        height: 520px;
        object-fit: cover;
        box-shadow: 0 32px 64px rgba(0,0,0,.4);
    }
    .floating-badge {
        position: absolute;
        background: white;
        border-radius: .875rem;
        padding: .875rem 1.25rem;
        box-shadow: 0 16px 40px rgba(0,0,0,.15);
        display: flex;
        align-items: center;
        gap: .75rem;
        animation: float 4s ease-in-out infinite;
    }
    .floating-badge-1 { top: 2rem; left: -1.5rem; animation-delay: 0s; }
    .floating-badge-2 { bottom: 3rem; right: -1.5rem; animation-delay: 1.5s; }
    @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }

    .process-step::before {
        content: '';
        position: absolute;
        top: 32px; left: calc(50% + 40px);
        width: calc(100% - 80px); height: 2px;
        background: linear-gradient(90deg, #F59E0B, transparent);
        border-radius: 1px;
    }
    .process-step:last-child::before { display: none; }

    .category-img {
        width: 100%; height: 200px; object-fit: cover;
        border-radius: .75rem .75rem 0 0;
        transition: transform .4s ease;
    }
    .card:hover .category-img { transform: scale(1.05); }
    .category-img-wrap { overflow: hidden; border-radius: .75rem .75rem 0 0; }

    .testimonial-avatar {
        width: 48px; height: 48px; border-radius: 50%; object-fit: cover;
        border: 2px solid #F59E0B;
    }
</style>
@endsection

@section('content')

{{-- ══════════════════════════════════════════
     HERO
══════════════════════════════════════════ --}}
<section class="hero-bg">
    <div class="hero-bg-img"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-20 lg:py-28 relative z-10">
        <div class="grid gap-5 items-center">

            {{-- Left --}}
            <div>
                <div class="inline-flex items-center bg-amber-400/20 border border-amber-400/30 rounded-full px-4 py-1.5 mb-6">
                    <span class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></span>
                    <span class="text-amber-400 text-xs font-semibold uppercase tracking-wider">Reconversion Professionnelle — Cameroun</span>
                </div>
                <h1 class="text-4xl lg:text-5xl xl:text-6xl font-black text-white leading-tight">
                    Votre <span class="gradient-text">nouveau départ</span><br>
                    professionnel<br>
                    commence ici
                </h1>
                <p class="text-slate-300 text-lg mt-6 leading-relaxed max-w-lg">
                    Accompagnement personnalisé pour votre reconversion professionnelle au Cameroun. Bilan de compétences, formations certifiantes, coaching et placement.
                </p>
                <div class="flex flex-wrap gap-4 mt-9">
                    <a href="{{ route('appointments.create') }}" class="btn-primary text-base px-7 py-3.5">
                        <i class="fas fa-calendar-check mr-2.5"></i>Prendre RDV
                    </a>
                    <a href="{{ route('courses.index') }}" class="btn-outline text-base px-7 py-3.5">
                        <i class="fas fa-play-circle mr-2.5"></i>Nos formations
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════
     SERVICES
══════════════════════════════════════════ --}}
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-14">
            <span class="eyebrow">Nos domaines</span>
            <h2 class="section-title mt-2">Ce que nous faisons pour vous</h2>
            <div class="divider mx-auto mt-4"></div>
            <p class="section-sub max-w-xl mx-auto mt-4">
                Des solutions complètes pour chaque étape de votre parcours de reconversion professionnelle au Cameroun.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['Reconversion','fa-sync-alt','#EFF6FF','#2563EB','https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=70','Bilan, plan d\'action et formation sur mesure pour changer de voie.'],
                ['Transition','fa-arrows-alt','#FFF7ED','#EA580C','https://images.unsplash.com/photo-1551836022-d5d88e9218df?w=400&q=70','Analyse de compétences, repositionnement et intégration réussie.'],
                ['Développement','fa-seedling','#F0FDF4','#16A34A','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=400&q=70','Coaching individuel, soft skills et leadership pour évoluer.'],
                ['Organismes','fa-building','#FAF5FF','#9333EA','https://images.unsplash.com/photo-1497366216548-37526070297c?w=400&q=70','Qualiopie, OPCO, ingénierie de formation sur mesure.'],
            ] as [$cat,$icon,$bg,$color,$img,$desc])
            <div class="card overflow-hidden group">
                <div class="category-img-wrap">
                    <img src="{{ $img }}" alt="{{ $cat }}" class="category-img">
                </div>
                <div class="p-6">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:{{ $bg }}">
                        <i class="fas {{ $icon }}" style="color:{{ $color }}"></i>
                    </div>
                    <h3 class="font-bold text-slate-800 text-lg mb-2">{{ $cat }}</h3>
                    <p class="text-slate-500 text-sm leading-relaxed mb-4">{{ $desc }}</p>
                    <a href="{{ route('services.category', $cat) }}" class="text-sm font-semibold flex items-center gap-1.5 group-hover:gap-2.5 transition-all" style="color:{{ $color }}">
                        Découvrir <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════
     ABOUT BANNER
══════════════════════════════════════════ --}}
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            {{-- Image collage --}}
            <div class="relative">
                <img
                    src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=700&q=80"
                    alt="Équipe de professionnels"
                    class="rounded-2xl w-full h-80 object-cover shadow-2xl"
                >
                <div class="absolute -bottom-6 -right-6 w-48 h-36 rounded-xl overflow-hidden border-4 border-white shadow-xl hidden lg:block">
                    <img
                        src="https://images.unsplash.com/photo-1573496799652-408c2ac9fe98?w=300&q=80"
                        alt="Coaching"
                        class="w-full h-full object-cover"
                    >
                </div>
                {{-- Badge stats --}}
                <div class="absolute -top-4 -left-4 bg-amber-400 text-blue-900 rounded-xl p-4 shadow-xl hidden lg:block">
                    <p class="text-2xl font-black">10+</p>
                    <p class="text-xs font-bold">Années d'exp.</p>
                </div>
            </div>

            {{-- Content --}}
            <div class="lg:pl-6">
                <span class="eyebrow">Qui sommes-nous</span>
                <h2 class="section-title mt-2">Experts en reconversion professionnelle</h2>
                <div class="divider mt-4 mb-6"></div>
                <p class="section-sub mb-6">
                    Depuis plus de 10 ans, nous accompagnons les professionnels camerounais dans leurs transitions de carrière avec une approche personnalisée et des résultats concrets.
                </p>
                <div class="space-y-4 mb-8">
                    @foreach([
                        ['fa-check-circle','text-green-500','Accompagnement de A à Z, du bilan au placement'],
                        ['fa-check-circle','text-green-500','Formateurs certifiés et expérimentés'],
                        ['fa-check-circle','text-green-500','Réseau de partenaires employeurs au Cameroun'],
                        ['fa-check-circle','text-green-500','Couverture des 10 régions du pays'],
                    ] as [$icon,$color,$text])
                    <div class="flex items-center gap-3">
                        <i class="fas {{ $icon }} {{ $color }}"></i>
                        <span class="text-slate-600 text-sm">{{ $text }}</span>
                    </div>
                    @endforeach
                </div>
                <a href="{{ route('about') }}" class="btn-dark">
                    En savoir plus <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════
     PROCESS
══════════════════════════════════════════ --}}
<section class="py-24" style="background:linear-gradient(135deg,#070F1F 0%,#0F2D5E 100%)">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-16">
            <span class="text-amber-400 text-xs font-bold uppercase tracking-widest">Comment ça marche</span>
            <h2 class="text-3xl font-extrabold text-white mt-2">4 étapes vers votre nouvelle carrière</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
            @foreach([
                ['01','fa-search','Diagnostic','Évaluation complète de votre profil, compétences et aspirations.','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=300&q=70'],
                ['02','fa-map-marked-alt','Plan d\'action','Création d\'un plan de reconversion personnalisé et réaliste.','https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=300&q=70'],
                ['03','fa-book-open','Formation','Accès aux formations adaptées à votre nouveau projet professionnel.','https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=300&q=70'],
                ['04','fa-briefcase','Placement','Accompagnement jusqu\'à votre intégration dans le nouvel emploi.','https://images.unsplash.com/photo-1521791136064-7986c2920216?w=300&q=70'],
            ] as [$num,$icon,$title,$desc,$img])
            <div class="text-center relative process-step">
                <div class="relative inline-block mb-5">
                    <img src="{{ $img }}" alt="{{ $title }}"
                         class="w-20 h-20 rounded-2xl object-cover mx-auto shadow-lg border-4 border-white/20">
                    <div class="absolute -top-2 -right-2 w-7 h-7 bg-amber-400 rounded-full flex items-center justify-center">
                        <span class="text-blue-900 font-black text-xs">{{ $num }}</span>
                    </div>
                </div>
                <h3 class="text-white font-bold text-base mb-2">{{ $title }}</h3>
                <p class="text-slate-400 text-sm leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════
     FORMATIONS
══════════════════════════════════════════ --}}
@if($upcomingCourses->count() > 0)
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <span class="eyebrow">À venir</span>
                <h2 class="section-title mt-2">Formations disponibles</h2>
                <div class="divider mt-4"></div>
            </div>
            <a href="{{ route('courses.index') }}" class="btn-dark whitespace-nowrap">
                Voir tout <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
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
            @foreach($upcomingCourses->take(3) as $i => $course)
            <div class="card overflow-hidden group">
                <div class="relative overflow-hidden" style="height:200px">
                    <img src="{{ $courseImgs[$i % count($courseImgs)] }}" alt="{{ $course->title }}"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/70 to-transparent"></div>
                    <span class="badge bg-amber-400 text-blue-900 absolute bottom-3 left-4">{{ $course->category }}</span>
                    @if($course->format)
                    <span class="badge bg-white/20 text-white absolute top-3 right-3">{{ $course->format }}</span>
                    @endif
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-slate-800 text-base mb-2 leading-snug">{{ $course->title }}</h3>
                    <p class="text-slate-500 text-sm mb-5 leading-relaxed">{{ Str::limit($course->description, 90) }}</p>
                    <div class="flex items-center justify-between text-xs text-slate-500 border-t pt-4 mb-4">
                        <span class="flex items-center gap-1.5"><i class="fas fa-clock text-blue-500"></i>{{ $course->duration_hours }}h</span>
                        <span class="flex items-center gap-1.5"><i class="fas fa-users text-blue-500"></i>{{ $course->current_participants }}/{{ $course->max_participants }}</span>
                        <span class="font-bold text-amber-600">{{ number_format($course->price,0,',',' ') }} XAF</span>
                    </div>
                    <a href="{{ route('courses.show', $course) }}" class="btn-primary w-full justify-center text-sm py-2.5">
                        Voir les détails
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══════════════════════════════════════════
     RESSOURCES
══════════════════════════════════════════ --}}
@if($resources->count() > 0)
<section class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <span class="eyebrow">Gratuit</span>
                <h2 class="section-title mt-2">Ressources & Guides</h2>
                <div class="divider mt-4"></div>
            </div>
            <a href="{{ route('resources.index') }}" class="btn-dark whitespace-nowrap">
                Toutes les ressources <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            @foreach($resources->take(3) as $resource)
            @php
                $types = ['guide'=>['#EFF6FF','#2563EB','fa-book'],'template'=>['#F0FDF4','#16A34A','fa-file-alt'],'article'=>['#FFF7ED','#EA580C','fa-newspaper'],'ebook'=>['#FAF5FF','#9333EA','fa-tablet-alt']];
                [$bg,$color,$icon] = $types[$resource->type] ?? ['#F8FAFC','#64748B','fa-file'];
            @endphp
            <div class="card p-6">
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
                        <p class="text-slate-500 text-xs leading-relaxed mb-4">{{ Str::limit($resource->description, 80) }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-slate-400 flex items-center gap-1">
                                <i class="fas fa-download"></i>{{ $resource->download_count }}
                            </span>
                            <a href="{{ route('resources.show', $resource) }}" class="text-xs font-bold flex items-center gap-1.5" style="color:{{ $color }}">
                                Accéder <i class="fas fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══════════════════════════════════════════
     TESTIMONIALS — SUIVI DU CTA COLLÉ AU FOOTER
══════════════════════════════════════════ --}}
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-14">
            <span class="eyebrow">Témoignages</span>
            <h2 class="section-title mt-2">Ils nous font confiance</h2>
            <div class="divider mx-auto mt-4"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            @foreach([
                ['https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=100&q=80','Marie Nguema','Reconvertie en Développeuse Web','Grâce à Reconversion Pro, j\'ai réussi ma transition vers l\'informatique. L\'accompagnement était exceptionnel et très adapté au contexte camerounais.'],
                ['https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=80','Jean-Pierre Mvondo','Maintenant Chef de Projet','Le bilan de compétences m\'a permis de me découvrir. Aujourd\'hui je manage une équipe de 15 personnes à Douala.'],
                ['https://images.unsplash.com/photo-1573496799652-408c2ac9fe98?w=100&q=80','Sandrine Biya','Coach Certifiée','La formation en coaching était de très haute qualité. Je recommande vivement à tous ceux qui souhaitent évoluer professionnellement.'],
            ] as [$avatar,$name,$title,$quote])
            <div class="card p-7">
                <div class="flex gap-0.5 mb-4">
                    @for($s=0;$s<5;$s++)<i class="fas fa-star text-amber-400 text-sm"></i>@endfor
                </div>
                <p class="text-slate-600 text-sm leading-relaxed mb-6 italic">"{{ $quote }}"</p>
                <div class="flex items-center gap-3 pt-4 border-t">
                    <img src="{{ $avatar }}" alt="{{ $name }}" class="testimonial-avatar">
                    <div>
                        <p class="font-bold text-slate-800 text-sm">{{ $name }}</p>
                        <p class="text-slate-400 text-xs">{{ $title }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ── CTA COLLÉ AU FOOTER ── --}}
    <section class="py-16 mx-0 bottom-0 relative overflow-hidden" style="background:linear-gradient(135deg,#0F2D5E,#1A4080)">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=1200&q=70"
                 class="w-full h-full object-cover opacity-10" alt="">
        </div>
        <div class="max-w-3xl mx-auto px-4 text-center relative z-10">
            <span class="text-amber-400 text-xs font-bold uppercase tracking-widest">Passez à l'action</span>
            <h2 class="text-3xl font-extrabold text-white mt-3">Prêt à changer de carrière ?</h2>
            <p class="text-slate-300 mt-4 leading-relaxed">Premier entretien gratuit avec un de nos conseillers experts.</p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="{{ route('appointments.create') }}" class="btn-primary px-8 py-3">
                    <i class="fas fa-calendar-check mr-2"></i>Prendre rendez-vous
                </a>
                <a href="{{ route('contact') }}" class="btn-outline px-8 py-3">
                    <i class="fas fa-envelope mr-2"></i>Nous contacter
                </a>
            </div>
        </div>
    </section>



@endsection
