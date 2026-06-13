@extends('layout')

@section('title', 'Mes formations')

@section('content')
    <div class="bg-gradient-to-r from-blue-900 to-purple-900 text-white py-16">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl font-bold mb-2">Mes formations</h1>
            <p class="text-gray-300">Suivez vos inscriptions et votre progression</p>
        </div>
    </div>

    <div class="container mx-auto px-4 py-16">
        @if($enrollments->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($enrollments as $enrollment)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <span class="text-xs font-bold text-white px-3 py-1 rounded
                                    {{ $enrollment->status === 'completed' ? 'bg-green-500' :
                                      ($enrollment->status === 'enrolled' ? 'bg-blue-500' :
                                      ($enrollment->status === 'cancelled' ? 'bg-red-500' : 'bg-yellow-500')) }}">
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                                <span class="text-xs font-bold px-2 py-1 rounded
                                    {{ $enrollment->payment_status === 'completed' ? 'bg-green-100 text-green-700' :
                                      ($enrollment->payment_status === 'partial' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700') }}">
                                    Paiement : {{ $enrollment->payment_status }}
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-gray-800 mb-2">
                                {{ $enrollment->course->title ?? 'Formation supprimée' }}
                            </h3>

                            <div class="text-sm text-gray-600 space-y-1 mb-4">
                                <p><i class="fas fa-calendar mr-2 text-yellow-500"></i>
                                    Début : {{ $enrollment->course->start_date?->format('d/m/Y') ?? '—' }}
                                </p>
                                <p><i class="fas fa-map-marker-alt mr-2 text-yellow-500"></i>
                                    {{ $enrollment->course->location ?? '—' }}
                                </p>
                                <p><i class="fas fa-coins mr-2 text-yellow-500"></i>
                                    {{ number_format($enrollment->paid_amount, 0, ',', ' ') }} XAF payés
                                    @if($enrollment->remaining_amount > 0)
                                        <span class="text-red-500">({{ number_format($enrollment->remaining_amount, 0, ',', ' ') }} XAF restants)</span>
                                    @endif
                                </p>
                            </div>

                            @if($enrollment->course)
                                <a href="{{ route('courses.show', $enrollment->course) }}"
                                   class="btn-primary w-full text-center block text-sm">
                                    Voir la formation
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">{{ $enrollments->links() }}</div>
        @else
            <div class="text-center py-16">
                <i class="fas fa-graduation-cap text-6xl text-gray-300 mb-4"></i>
                <h2 class="text-xl font-bold text-gray-600 mb-2">Aucune inscription</h2>
                <p class="text-gray-500 mb-6">Vous n'êtes inscrit à aucune formation pour le moment.</p>
                <a href="{{ route('courses.index') }}" class="btn-primary inline-block">
                    <i class="fas fa-search mr-2"></i>Découvrir nos formations
                </a>
            </div>
        @endif
    </div>
@endsection
