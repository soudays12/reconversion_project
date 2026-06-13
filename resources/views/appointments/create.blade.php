@extends('layout')
@section('title', 'Demander un rendez-vous')

@section('content')

@include('partials.page-header', [
    'eyebrow'     => 'Nous rencontrer',
    'title'       => 'Prendre Rendez-vous',
    'subtitle'    => 'Remplissez le formulaire pour programmer votre entretien gratuit.',
    'breadcrumbs' => [['label' => 'Rendez-vous']],
])

<div class="max-w-2xl mx-auto px-4 sm:px-6 py-16">
    <div class="card p-8">
        <form action="{{ route('appointments.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Prénom *</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" required
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition @error('first_name') border-red-400 @enderror">
                    @error('first_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nom *</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" required
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition @error('last_name') border-red-400 @enderror">
                    @error('last_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition @error('email') border-red-400 @enderror">
                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Téléphone *</label>
                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+237 6XX XXX XXX" required
                    class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition @error('phone') border-red-400 @enderror">
                @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Ville *</label>
                    <input type="text" name="city" value="{{ old('city') }}" placeholder="Ex: Yaoundé" required
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition @error('city') border-red-400 @enderror">
                    @error('city')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Région *</label>
                    <select name="region" required class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition text-slate-600 @error('region') border-red-400 @enderror">
                        <option value="">-- Sélectionnez --</option>
                        @foreach(['Adamaoua','Centre','Est','Extrême-Nord','Littoral','Nord','Nord-Ouest','Ouest','Sud','Sud-Ouest'] as $r)
                        <option value="{{ $r }}" {{ old('region') == $r ? 'selected' : '' }}>{{ $r }}</option>
                        @endforeach
                    </select>
                    @error('region')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Type de service *</label>
                <select name="service_type" required class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition text-slate-600 @error('service_type') border-red-400 @enderror">
                    <option value="">-- Sélectionnez --</option>
                    <option value="Reconversion" {{ old('service_type') == 'Reconversion' ? 'selected' : '' }}>Reconversion</option>
                    <option value="Transition" {{ old('service_type') == 'Transition' ? 'selected' : '' }}>Transition Professionnelle</option>
                    <option value="Développement" {{ old('service_type') == 'Développement' ? 'selected' : '' }}>Développement Personnel</option>
                </select>
                @error('service_type')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Date souhaitée *</label>
                <input type="date" name="appointment_date" value="{{ old('appointment_date') }}" required
                    class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition @error('appointment_date') border-red-400 @enderror">
                @error('appointment_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Message</label>
                <textarea name="message" rows="4" placeholder="Décrivez votre situation et vos objectifs..."
                    class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition resize-none">{{ old('message') }}</textarea>
                @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-4 pt-2">
                <button type="submit" class="btn-primary flex-1 justify-center py-3">
                    <i class="fas fa-calendar-check mr-2"></i>Envoyer la demande
                </button>
                <a href="{{ route('home') }}" class="btn-dark flex-1 justify-center py-3">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
