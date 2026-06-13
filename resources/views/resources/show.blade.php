@extends('layout')

@section('title', $resource->title)

@section('content')
    <div class="bg-gradient-to-r from-blue-900 to-purple-900 text-white py-12">
        <div class="container mx-auto px-4">
            <a href="{{ route('resources.index') }}" class="text-gray-300 hover:text-white mb-4">
                <i class="fas fa-arrow-left mr-2"></i>Retour aux ressources
            </a>
            <h1 class="text-4xl font-bold">{{ $resource->title }}</h1>
        </div>
    </div>

    <div class="container mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="md:col-span-2">
                <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-96 rounded-lg flex items-center justify-center mb-8">
                    <i class="fas fa-file text-7xl text-white opacity-20"></i>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="flex gap-2 mb-6">
                        <span class="text-sm font-bold text-white bg-blue-500 px-4 py-1 rounded">
                            {{ $resource->type }}
                        </span>
                        <span class="text-sm font-bold text-white bg-gray-500 px-4 py-1 rounded">
                            {{ $resource->category }}
                        </span>
                    </div>

                    <h2 class="text-2xl font-bold mb-6">Description</h2>
                    <p class="text-gray-700 mb-6 leading-relaxed">{{ $resource->description }}</p>

                    @if($resource->author)
                        <div class="bg-gray-50 rounded-lg p-4 mb-6 border border-gray-200">
                            <p class="text-gray-600 text-sm">Auteur</p>
                            <p class="text-gray-800 font-bold">{{ $resource->author }}</p>
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4 mb-8 pt-8 border-t">
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Type de ressource</p>
                            <p class="text-lg font-bold text-gray-800">{{ ucfirst($resource->type) }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Téléchargements</p>
                            <p class="text-lg font-bold text-gray-800">{{ $resource->download_count }}</p>
                        </div>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                        <h3 class="font-bold text-blue-900 mb-2">
                            <i class="fas fa-info-circle mr-2"></i>À propos de cette ressource
                        </h3>
                        <p class="text-blue-900">
                            Cette ressource est gratuite et disponible pour téléchargement. 
                            Elle a été téléchargée {{ $resource->download_count }} fois par d'autres utilisateurs.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-lg shadow-lg p-8 sticky top-24">
                    <h3 class="text-2xl font-bold mb-6 text-gray-800">{{ $resource->title }}</h3>

                    <div class="mb-8 pb-8 border-b">
                        <p class="text-gray-600 mb-2">Type</p>
                        <p class="text-lg font-bold text-gray-800">{{ ucfirst($resource->type) }}</p>
                    </div>

                    <div class="mb-8 pb-8 border-b">
                        <p class="text-gray-600 mb-2">Catégorie</p>
                        <p class="text-lg font-bold text-gray-800">{{ $resource->category }}</p>
                    </div>

                    <div class="mb-8 pb-8 border-b">
                        <p class="text-gray-600 mb-2">Accès</p>
                        <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded font-bold">
                            Gratuit
                        </span>
                    </div>

                    @if($resource->file_path)
                        <a href="{{ route('resources.download', $resource) }}" class="btn-primary w-full text-center block mb-4">
                            <i class="fas fa-download mr-2"></i>Télécharger
                        </a>
                    @elseif($resource->external_link)
                        <a href="{{ route('resources.redirect', $resource) }}" target="_blank" class="btn-primary w-full text-center block mb-4">
                            <i class="fas fa-external-link-alt mr-2"></i>Ouvrir
                        </a>
                    @endif

                    <a href="{{ route('resources.index') }}" class="btn-outline w-full text-center block">
                        <i class="fas fa-list mr-2"></i>Autres ressources
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
