@extends('admin.layout')
@section('title', 'Modifier la catégorie')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" id="cat-form">
            @csrf @method('PUT')
            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Nom *</label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Description <span class="text-gray-400 font-normal">(optionnel)</span></label>
                    <textarea name="description" rows="4"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('description') }}</textarea>
                </div>
            </div>
            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="bg-[#D15031] text-white text-sm px-6 py-2.5 rounded-lg hover:bg-[#b8442a]">
                    Sauvegarder
                </button>
                <a href="{{ route('admin.categories.index') }}" class="text-sm text-gray-500">Annuler</a>
            </div>
        </form>
    </div>

    <div class="space-y-4">
        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5 space-y-4">
            <h3 class="text-sm font-semibold text-[#212B52]">Paramètres</h3>
            <div>
                <label class="block text-sm font-medium text-[#212B52] mb-1">Type *</label>
                <select name="type" form="cat-form" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    <option value="blog" {{ $category->type === 'blog' ? 'selected' : '' }}>Blog</option>
                    <option value="projet" {{ $category->type === 'projet' ? 'selected' : '' }}>Projet</option>
                </select>
            </div>
        </div>

        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5">
            <h3 class="text-sm font-semibold text-[#212B52] mb-3">Informations</h3>
            <ul class="space-y-2 text-xs text-gray-500">
                <li class="flex justify-between">
                    <span>Slug</span>
                    <span class="font-mono font-medium text-[#212B52]">{{ $category->slug }}</span>
                </li>
                <li class="flex justify-between">
                    <span>Créé le</span>
                    <span class="font-medium text-[#212B52]">{{ $category->created_at->format('d/m/Y') }}</span>
                </li>
                <li class="flex justify-between">
                    <span>Projets liés</span>
                    <span class="font-medium text-[#212B52]">{{ $category->projects->count() }}</span>
                </li>
                <li class="flex justify-between">
                    <span>Articles liés</span>
                    <span class="font-medium text-[#212B52]">{{ $category->posts->count() }}</span>
                </li>
            </ul>
        </div>
    </div>

</div>
@endsection
