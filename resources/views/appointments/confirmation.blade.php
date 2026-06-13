@extends('layout')

@section('title', 'Confirmation de rendez-vous')

@section('content')
    <div class="container mx-auto px-4 py-16">
        <div class="max-w-2xl mx-auto">
            <div class="bg-green-50 border-l-4 border-green-500 p-8 rounded-lg">
                <div class="flex items-center mb-6">
                    <i class="fas fa-check-circle text-4xl text-green-500 mr-4"></i>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Demande enregistrée avec succès!</h1>
                        <p class="text-gray-600">Merci de votre confiance</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg p-8 mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Détails de votre rendez-vous</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-gray-600 text-sm">Nom Complet</p>
                            <p class="text-gray-800 font-bold">{{ $appointment->full_name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Email</p>
                            <p class="text-gray-800 font-bold">{{ $appointment->email }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Téléphone</p>
                            <p class="text-gray-800 font-bold">{{ $appointment->phone }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Région</p>
                            <p class="text-gray-800 font-bold">{{ $appointment->region }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Type de Service</p>
                            <p class="text-gray-800 font-bold">{{ $appointment->service_type }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Date Souhaitée</p>
                            <p class="text-gray-800 font-bold">{{ $appointment->appointment_date->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-gray-600 text-sm">Statut</p>
                            <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded font-bold">
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                    <h3 class="font-bold text-blue-900 mb-2">
                        <i class="fas fa-info-circle mr-2"></i>Prochaines étapes
                    </h3>
                    <ul class="text-blue-900 space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Vous recevrez une confirmation par email</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Notre équipe vous contactera par téléphone</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Nous confirmerons la date et l'heure de votre rendez-vous</li>
                    </ul>
                </div>

                <div class="flex gap-4">
                    <a href="{{ route('home') }}" class="btn-primary flex-1 text-center">
                        <i class="fas fa-home mr-2"></i>Retour à l'accueil
                    </a>
                    <a href="{{ route('courses.index') }}" class="btn-outline flex-1 text-center">
                        <i class="fas fa-graduation-cap mr-2"></i>Voir les formations
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
