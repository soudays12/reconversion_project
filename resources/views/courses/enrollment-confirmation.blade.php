@extends('layout')

@section('title', 'Confirmation d\'inscription')

@section('content')
    <div class="container mx-auto px-4 py-16">
        <div class="max-w-2xl mx-auto">
            <div class="bg-green-50 border-l-4 border-green-500 p-8 rounded-lg">
                <div class="flex items-center mb-6">
                    <i class="fas fa-check-circle text-4xl text-green-500 mr-4"></i>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Inscription confirmée!</h1>
                        <p class="text-gray-600">Merci de votre inscription</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg p-8 mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Détails de votre inscription</h2>
                    
                    <div class="grid grid-cols-1 gap-6 mb-8 pb-8 border-b">
                        <div>
                            <p class="text-gray-600 text-sm">Formation</p>
                            <p class="text-gray-800 font-bold text-lg">{{ $enrollment->course->title }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-600 text-sm">Prénom</p>
                                <p class="text-gray-800 font-bold">{{ $enrollment->first_name }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm">Nom</p>
                                <p class="text-gray-800 font-bold">{{ $enrollment->last_name }}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-600 text-sm">Email</p>
                                <p class="text-gray-800 font-bold">{{ $enrollment->email }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm">Téléphone</p>
                                <p class="text-gray-800 font-bold">{{ $enrollment->phone }}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-600 text-sm">Région</p>
                                <p class="text-gray-800 font-bold">{{ $enrollment->region }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm">Statut</p>
                                <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded font-bold">
                                    Inscrit
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div>
                            <p class="text-gray-600 text-sm">Date de début</p>
                            <p class="text-gray-800 font-bold">{{ $enrollment->course->start_date->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Durée</p>
                            <p class="text-gray-800 font-bold">{{ $enrollment->course->duration_hours }}h</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-gray-600 text-sm mb-2">Prix</p>
                        <p class="text-2xl font-bold text-yellow-500">
                            {{ $enrollment->course->price > 0 ? $enrollment->course->price . ' XAF' : 'Gratuit' }}
                        </p>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                    <h3 class="font-bold text-blue-900 mb-3">
                        <i class="fas fa-info-circle mr-2"></i>Prochaines étapes
                    </h3>
                    <ul class="text-blue-900 space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Vous recevrez une confirmation par email</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Les modalités de paiement vous seront envoyées</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Vous recevrez les détails de la formation par email</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Gardez votre numéro d'inscription: <strong>{{ $enrollment->id }}</strong></li>
                    </ul>
                </div>

                <div class="flex gap-4">
                    <a href="{{ route('home') }}" class="btn-primary flex-1 text-center">
                        <i class="fas fa-home mr-2"></i>Retour à l'accueil
                    </a>
                    <a href="{{ route('courses.index') }}" class="btn-outline flex-1 text-center">
                        <i class="fas fa-graduation-cap mr-2"></i>Voir d'autres formations
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
