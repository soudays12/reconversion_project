@extends('layout')
@section('title', $course->title)

@section('content')

@include('partials.page-header', [
    'eyebrow'     => 'Formation',
    'title'       => $course->title,
    'subtitle'    => $course->category . ' — ' . ucfirst($course->level),
    'breadcrumbs' => [
        ['label' => 'Formations', 'route' => 'courses.index'],
        ['label' => Str::limit($course->title, 40)],
    ],
])

    <div class="container mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="md:col-span-2">
                <div class="bg-gray-300 h-96 rounded-lg flex items-center justify-center mb-8">
                    <p class="text-gray-500"><i class="fas fa-book text-6xl"></i></p>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                    <h2 class="text-2xl font-bold mb-6">À propos de cette formation</h2>
                    <p class="text-gray-700 mb-6 leading-relaxed">{{ $course->description }}</p>

                    @if($course->objectives)
                        <h3 class="text-xl font-bold mb-4">Objectifs</h3>
                        <p class="text-gray-700 mb-6 leading-relaxed">{{ $course->objectives }}</p>
                    @endif

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-6 mb-8 pt-8 border-t">
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Durée</p>
                            <p class="text-lg font-bold text-gray-800">{{ $course->duration_hours }}h</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Niveau</p>
                            <p class="text-lg font-bold text-gray-800">{{ ucfirst($course->level) }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Format</p>
                            <p class="text-lg font-bold text-gray-800">{{ ucfirst($course->format) }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Instructeur</p>
                            <p class="text-lg font-bold text-gray-800">{{ $course->instructor ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Lieu</p>
                            <p class="text-lg font-bold text-gray-800">{{ $course->location ?? 'En ligne' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Places restantes</p>
                            <p class="text-lg font-bold text-gray-800">{{ $course->available_seats }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-lg shadow-lg p-8 sticky top-24">
                    <div class="mb-8">
                        <p class="text-gray-600 mb-2">Prix</p>
                        <h3 class="text-4xl font-bold text-yellow-500">
                            {{ $course->price > 0 ? $course->price . ' XAF' : 'Gratuit' }}
                        </h3>
                    </div>

                    <div class="mb-8 pb-8 border-b">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-gray-600">Participants</span>
                            <span class="text-lg font-bold">{{ $course->current_participants }}/{{ $course->max_participants }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: {{ ($course->current_participants / $course->max_participants) * 100 }}%"></div>
                        </div>
                    </div>

                    <div class="mb-8 pb-8 border-b">
                        <p class="text-gray-600 mb-2">Débute le</p>
                        <p class="text-lg font-bold text-gray-800">{{ $course->start_date->format('d/m/Y') }}</p>
                        @if($course->end_date)
                            <p class="text-gray-600 text-sm mt-2">Se termine le {{ $course->end_date->format('d/m/Y') }}</p>
                        @endif
                    </div>

                    @if($course->isAvailable())
                        <form action="{{ route('courses.enroll', $course) }}" method="POST" class="space-y-4">
                            @csrf
                            
                            <div>
                                <label for="first_name" class="block text-gray-700 font-bold mb-2">Prénom</label>
                                <input type="text" id="first_name" name="first_name" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                                       value="{{ auth()->user()->first_name ?? old('first_name') }}" required>
                                @error('first_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="last_name" class="block text-gray-700 font-bold mb-2">Nom</label>
                                <input type="text" id="last_name" name="last_name"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                                       value="{{ auth()->user()->last_name ?? old('last_name') }}" required>
                                @error('last_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-gray-700 font-bold mb-2">Email</label>
                                <input type="email" id="email" name="email"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                                       value="{{ auth()->user()->email ?? old('email') }}" required>
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="block text-gray-700 font-bold mb-2">Téléphone</label>
                                <input type="tel" id="phone" name="phone"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                                       value="{{ old('phone') }}" required>
                                @error('phone')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="city" class="block text-gray-700 font-bold mb-2">Ville</label>
                                <input type="text" id="city" name="city"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                                       value="{{ old('city') }}" required>
                                @error('city')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="region" class="block text-gray-700 font-bold mb-2">Région</label>
                                <select id="region" name="region" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                                    <option value="">-- Sélectionnez --</option>
                                    <option value="Adamaoua">Adamaoua</option>
                                    <option value="Centre">Centre</option>
                                    <option value="Est">Est</option>
                                    <option value="Extrême-Nord">Extrême-Nord</option>
                                    <option value="Littoral">Littoral</option>
                                    <option value="Nord">Nord</option>
                                    <option value="Nord-Ouest">Nord-Ouest</option>
                                    <option value="Ouest">Ouest</option>
                                    <option value="Sud">Sud</option>
                                    <option value="Sud-Ouest">Sud-Ouest</option>
                                </select>
                                @error('region')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="btn-primary w-full">
                                <i class="fas fa-check mr-2"></i>S'inscrire à cette formation
                            </button>
                        </form>
                    @else
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <p class="text-red-700 font-bold">Cette formation est actuellement complète.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
