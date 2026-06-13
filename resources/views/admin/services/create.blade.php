@extends('admin.layout')
@section('title', isset($service) ? 'Modifier le service' : 'Nouveau service')

@section('content')
<div class="max-w-2xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.services') }}" class="text-slate-400 hover:text-slate-700">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 class="font-bold text-slate-700">{{ isset($service) ? 'Modifier le service' : 'Nouveau service' }}</h2>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <form method="POST"
              action="{{ isset($service) ? route('admin.services.update', $service) : route('admin.services.store') }}"
              class="space-y-5">
            @csrf
            @if(isset($service)) @method('PATCH') @endif

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nom *</label>
                <input type="text" name="name" value="{{ old('name', $service->name ?? '') }}" required
                    class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 @error('name') border-red-400 @enderror">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Description *</label>
                <textarea name="description" rows="3" required
                    class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 resize-none @error('description') border-red-400 @enderror">{{ old('description', $service->description ?? '') }}</textarea>
                @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Catégorie *</label>
                    <select name="category" required class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                        @foreach(['Reconversion','Transition','Développement','Organismes'] as $c)
                        <option value="{{ $c }}" {{ old('category', $service->category ?? '') == $c ? 'selected':'' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Icône FontAwesome</label>
                    <input type="text" name="icon" value="{{ old('icon', $service->icon ?? 'fa-briefcase') }}"
                        placeholder="fa-briefcase"
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                    <p class="text-xs text-slate-400 mt-1">Ex: fa-briefcase, fa-chart-line, fa-book</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Ordre d'affichage</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" min="0"
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div class="flex items-center gap-3 pt-6">
                    <input type="checkbox" name="is_active" id="is_active" value="1" class="accent-amber-500 w-4 h-4"
                        {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
                    <label for="is_active" class="text-sm font-medium text-slate-700">Service actif</label>
                </div>
            </div>

            <div class="flex gap-3 pt-2 border-t">
                <button type="submit" class="bg-amber-400 hover:bg-amber-500 text-slate-900 font-semibold px-6 py-2.5 rounded-lg text-sm transition">
                    <i class="fas fa-save mr-2"></i>{{ isset($service) ? 'Enregistrer' : 'Créer le service' }}
                </button>
                <a href="{{ route('admin.services') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-6 py-2.5 rounded-lg text-sm transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
