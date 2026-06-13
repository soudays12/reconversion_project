@extends('layout')

@section('title', $service->name)

@section('content')
    <div class="bg-gradient-to-r from-blue-900 to-purple-900 text-white py-12">
        <div class="container mx-auto px-4">
            <a href="{{ route('services.index') }}" class="text-gray-300 hover:text-white mb-4">
                <i class="fas fa-arrow-left mr-2"></i>Retour aux services
            </a>
            <h1 class="text-4xl font-bold">{{ $service->name }}</h1>
        </div>
    </div>

    <div class="container mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <!-- Main Content -->
            <div class="md:col-span-2">
                <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                    <h2 class="text-2xl font-bold mb-6">À propos de ce service</h2>
                    <p class="text-gray-700 mb-6 leading-relaxed text-lg">{{ $service->description }}</p>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
                        <h3 class="font-bold text-blue-900 mb-4">
                            <i class="fas fa-star mr-2"></i>Avantages de ce service
                        </h3>
                        <ul class="space-y-3 text-blue-900">
                            <li><i class="fas fa-check text-green-500 mr-3"></i>Accompagnement personnalisé</li>
                            <li><i class="fas fa-check text-green-500 mr-3"></i>Expertise reconnue au Cameroun</li>
                            <li><i class="fas fa-check text-green-500 mr-3"></i>Suivi régulier de votre progression</li>
                            <li><i class="fas fa-check text-green-500 mr-3"></i>Certification à la fin du programme</li>
                        </ul>
                    </div>

                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                        <h3 class="font-bold text-gray-800 mb-4">
                            <i class="fas fa-question-circle mr-2"></i>Comment accéder à ce service?
                        </h3>
                        <p class="text-gray-700 mb-4">
                            Contactez notre équipe de conseillers qui vous aide à:
                        </p>
                        <ul class="space-y-2 text-gray-700">
                            <li><i class="fas fa-arrow-right text-yellow-500 mr-2"></i>Évaluer votre situation actuelle</li>
                            <li><i class="fas fa-arrow-right text-yellow-500 mr-2"></i>Définir vos objectifs clairs</li>
                            <li><i class="fas fa-arrow-right text-yellow-500 mr-2"></i>Choisir le programme adapté</li>
                            <li><i class="fas fa-arrow-right text-yellow-500 mr-2"></i>Mettre en place un plan d'action</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-lg shadow-lg p-8 sticky top-24">
                    <div class="mb-8">
                        <div class="text-4xl text-yellow-400 mb-4">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $service->name }}</h3>
                        <p class="text-gray-600 mt-2">Catégorie: <strong>{{ $service->category }}</strong></p>
                    </div>

                    <div class="mb-8 pb-8 border-b">
                        <p class="text-gray-600 mb-2">Disponibilité</p>
                        <p class="text-lg font-bold text-green-600">
                            <i class="fas fa-check-circle mr-2"></i>Disponible
                        </p>
                    </div>

                    <a href="{{ route('appointments.create') }}" class="btn-primary w-full text-center block mb-4">
                        <i class="fas fa-calendar-check mr-2"></i>Demander RDV
                    </a>

                    <a href="{{ route('courses.index') }}" class="btn-outline w-full text-center block">
                        <i class="fas fa-graduation-cap mr-2"></i>Voir les formations
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
