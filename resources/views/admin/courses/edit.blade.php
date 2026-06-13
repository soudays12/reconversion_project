@extends('admin.layout')
@section('title', 'Modifier la formation')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.courses') }}" class="text-blue-600 hover:underline text-sm mb-6 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Retour
    </a>

    <div class="bg-white rounded-xl shadow p-6">
        <form method="POST" action="{{ route('admin.courses.update', $course) }}">
            @csrf @method('PATCH')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Titre</label>
                <input type="text" name="title" value="{{ old('title', $course->title) }}"
                    class="w-full border rounded px-3 py-2 @error('title') border-red-500 @enderror">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="4" class="w-full border rounded px-3 py-2">{{ old('description', $course->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prix (XAF)</label>
                    <input type="number" name="price" value="{{ old('price', $course->price) }}" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Places max</label>
                    <input type="number" name="max_participants" value="{{ old('max_participants', $course->max_participants) }}" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date de début</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $course->start_date?->format('Y-m-d')) }}" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date de fin</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $course->end_date?->format('Y-m-d')) }}" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="mb-6 flex items-center space-x-3">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ $course->is_active ? 'checked' : '' }}>
                <label for="is_active" class="text-sm font-medium text-gray-700">Formation active</label>
            </div>

            <button type="submit" class="bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-semibold px-6 py-2 rounded">
                Enregistrer les modifications
            </button>
        </form>
    </div>
</div>
@endsection
