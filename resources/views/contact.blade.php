@extends('layout')
@section('title', 'Contact')

@section('content')

@include('partials.page-header', [
    'eyebrow'     => 'Parlons-en',
    'title'       => 'Nous Contacter',
    'subtitle'    => 'Notre équipe est disponible pour répondre à toutes vos questions.',
    'breadcrumbs' => [['label' => 'Contact']],
])

{{-- Contact cards --}}
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        <div class="grid grid-cols-2 md:grid-cols-4 gap-5 mb-16">
            @foreach([
                ['fa-map-marker-alt','#EFF6FF','#2563EB','Adresse','Yaoundé, Cameroun'],
                ['fa-phone','#F0FDF4','#16A34A','Téléphone','+237 658 631 693'],
                ['fa-envelope','#FFF7ED','#EA580C','Email','info@reconversionpro.cm'],
                ['fa-clock','#FAF5FF','#9333EA','Horaires','Lun–Ven : 8h–18h'],
            ] as [$icon,$bg,$color,$label,$val])
            <div class="card p-6 text-center">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-3" style="background:{{ $bg }}">
                    <i class="fas {{ $icon }}" style="color:{{ $color }}"></i>
                </div>
                <p class="text-slate-500 text-xs font-semibold uppercase tracking-wider mb-1">{{ $label }}</p>
                <p class="text-slate-800 font-medium text-sm">{{ $val }}</p>
            </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">

            {{-- Form --}}
            <div class="lg:col-span-3">
                <div class="card p-8">
                    <h2 class="text-2xl font-bold text-slate-800 mb-2">Envoyer un message</h2>
                    <p class="text-slate-500 text-sm mb-8">Nous vous répondrons dans les 24 heures ouvrables.</p>
                    <form class="space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nom complet *</label>
                                <input type="text" name="name" placeholder="Jean Dupont"
                                    class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email *</label>
                                <input type="email" name="email" placeholder="jean@exemple.cm"
                                    class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Téléphone</label>
                                <input type="tel" name="phone" placeholder="+237 6XX XXX XXX"
                                    class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Sujet *</label>
                                <select name="subject" class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition text-slate-600">
                                    <option value="">Choisir un sujet</option>
                                    <option>Demande d'information</option>
                                    <option>Inscription formation</option>
                                    <option>Prise de rendez-vous</option>
                                    <option>Partenariat</option>
                                    <option>Autre</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Message *</label>
                            <textarea name="message" rows="5" placeholder="Décrivez votre demande..."
                                class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition resize-none"></textarea>
                        </div>
                        <button type="submit" class="btn-primary w-full justify-center flex items-center space-x-2">
                            <i class="fas fa-paper-plane"></i>
                            <span>Envoyer le message</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Sidebar info --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="card p-6">
                    <h3 class="font-bold text-slate-800 mb-4">Autres canaux</h3>
                    <div class="space-y-4">
                        @foreach([
                            ['fa-calendar-alt','Rendez-vous en ligne','Réservez un créneau','appointments.create',null],
                            ['fa-graduation-cap','Nos formations','Parcourez le catalogue','courses.index',null],
                        ] as [$icon,$title,$sub,$route,$param])
                        <a href="{{ route($route) }}" class="flex items-center space-x-4 p-3 rounded-xl hover:bg-slate-50 transition group">
                            <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center group-hover:bg-blue-100 transition">
                                <i class="fas {{ $icon }} text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-800 text-sm">{{ $title }}</p>
                                <p class="text-slate-400 text-xs">{{ $sub }}</p>
                            </div>
                            <i class="fas fa-arrow-right text-slate-300 ml-auto text-xs group-hover:text-blue-500 transition"></i>
                        </a>
                        @endforeach
                    </div>
                </div>

                <div class="card p-6 bg-gradient-to-br from-blue-900 to-blue-800 text-white">
                    <i class="fas fa-headset text-amber-400 text-2xl mb-3"></i>
                    <h3 class="font-bold text-lg mb-2">Besoin d'aide urgente ?</h3>
                    <p class="text-blue-200 text-sm mb-4">Notre équipe est disponible du lundi au vendredi.</p>
                    <a href="tel:+237658631693" class="btn-primary text-sm w-full text-center block">
                        <i class="fas fa-phone mr-2"></i>Appeler maintenant
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
