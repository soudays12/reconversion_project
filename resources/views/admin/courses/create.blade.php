@extends('admin.layout')
@section('title', 'Nouvelle formation')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.courses') }}" class="text-slate-400 hover:text-slate-700">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 class="font-bold text-slate-700">Nouvelle formation</h2>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <form method="POST" action="{{ route('admin.courses.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Titre *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 @error('title') border-red-400 @enderror">
                    @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Description *</label>
                    <textarea name="description" rows="3" required
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 resize-none">{{ old('description') }}</textarea>
                    @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Objectifs</label>
                    <textarea name="objectives" rows="2"
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 resize-none">{{ old('objectives') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Catégorie *</label>
                    <select name="category" required class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                        <option value="">-- Choisir --</option>
                        @foreach(['Reconversion','Développement','Bilan','Coaching','Transition'] as $c)
                        <option value="{{ $c }}" {{ old('category') == $c ? 'selected':'' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                    @error('category')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Niveau *</label>
                    <select name="level" required class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                        <option value="">-- Choisir --</option>
                        @foreach(['débutant','intermédiaire','avancé'] as $l)
                        <option value="{{ $l }}" {{ old('level') == $l ? 'selected':'' }}>{{ ucfirst($l) }}</option>
                        @endforeach
                    </select>
                    @error('level')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Format *</label>
                    <select name="format" required class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                        <option value="">-- Choisir --</option>
                        @foreach(['présentiel','en ligne','hybride'] as $f)
                        <option value="{{ $f }}" {{ old('format') == $f ? 'selected':'' }}>{{ ucfirst($f) }}</option>
                        @endforeach
                    </select>
                    @error('format')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Durée (heures) *</label>
                    <input type="number" name="duration_hours" value="{{ old('duration_hours') }}" min="1" required
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                    @error('duration_hours')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Prix (XAF) *</label>
                    <input type="number" name="price" value="{{ old('price', 0) }}" min="0" required
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                    @error('price')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Places max *</label>
                    <input type="number" name="max_participants" value="{{ old('max_participants', 20) }}" min="1" required
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                    @error('max_participants')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Instructeur</label>
                    <input type="text" name="instructor" value="{{ old('instructor') }}"
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Lieu</label>
                    <input type="text" name="location" value="{{ old('location') }}" placeholder="Ex: Yaoundé"
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Date de début *</label>
                    <input type="date" name="start_date" value="{{ old('start_date') }}" required
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                    @error('start_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Date de fin *</label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" required
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                    @error('end_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" id="is_active" value="1" checked class="accent-amber-500 w-4 h-4">
                    <label for="is_active" class="text-sm font-medium text-slate-700">Formation active</label>
                </div>
            </div>

            <div class="flex gap-3 pt-2 border-t">
                <button type="submit" class="bg-amber-400 hover:bg-amber-500 text-slate-900 font-semibold px-6 py-2.5 rounded-lg text-sm transition">
                    <i class="fas fa-plus mr-2"></i>Créer la formation
                </button>
                <a href="{{ route('admin.courses') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-6 py-2.5 rounded-lg text-sm transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
