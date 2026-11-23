@extends('admin.layout')
@section('title', 'Nouveau projet')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Formulaire principal --}}
    <div class="lg:col-span-2">
        <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data" id="project-form">
            @csrf

            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-6 space-y-5">

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Titre *</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]"
                           required>
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Résumé</label>
                    <textarea name="excerpt" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('excerpt') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Description complète</label>
                    <textarea name="description" rows="8"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Galerie photos</label>
                    <input type="file" name="images[]" accept="image/*" multiple
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#D15031]/10 file:text-[#D15031] hover:file:bg-green-100">
                    <p class="text-xs text-gray-400 mt-1">Sélectionnez plusieurs photos pour la galerie du projet.</p>
                </div>

            </div>

            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="bg-[#D15031] text-white text-sm px-6 py-2.5 rounded-lg hover:bg-[#b8442a]">
                    Créer le projet
                </button>
                <a href="{{ route('admin.projects.index') }}" class="text-sm text-gray-500 hover:text-[#212B52]">Annuler</a>
            </div>

        </form>
    </div>

    {{-- Sidebar droite --}}
    <div class="space-y-4">

        {{-- Statut + Catégorie --}}
        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5 space-y-4">
            <h3 class="text-sm font-semibold text-[#212B52]">Paramètres</h3>
            <div>
                <label class="block text-sm font-medium text-[#212B52] mb-1">Statut</label>
                <select name="status" form="project-form" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    <option value="published">Publié</option>
                    <option value="draft">Brouillon</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#212B52] mb-1">Catégorie</label>
                <select name="category_id" form="project-form" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    <option value="">— Aucune —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" name="is_featured" id="is_featured" form="project-form" value="1" {{ old('is_featured') ? 'checked' : '' }}
                       class="w-4 h-4 text-[#D15031] rounded">
                <label for="is_featured" class="text-sm text-[#212B52]">Mettre en avant</label>
            </div>
        </div>

        {{-- Fiche technique --}}
        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5 space-y-4">
            <div>
                <h3 class="text-sm font-semibold text-[#212B52]">Fiche technique</h3>
                <p class="text-xs text-gray-500 mt-0.5">Informations affichées sur la page du projet</p>
            </div>

            <div>
                <label class="block text-xs font-medium text-[#212B52] mb-1">Entreprise</label>
                <input type="text" name="client" form="project-form" value="{{ old('client', 'TS Multi-Techniques') }}"
                       placeholder="TS Multi-Techniques"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
            </div>

            <div>
                <label class="block text-xs font-medium text-[#212B52] mb-1">Localisation</label>
                <input type="text" name="location" form="project-form" value="{{ old('location', 'Marrakech, Maroc') }}"
                       placeholder="ex: Marrakech, Maroc"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-[#212B52] mb-1">Année</label>
                    <input type="text" name="year" form="project-form" value="{{ old('year', date('Y')) }}"
                           placeholder="ex: 2026"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#212B52] mb-1">Superficie</label>
                    <input type="text" name="surface" form="project-form" value="{{ old('surface') }}"
                           placeholder="ex: 450 m²"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-[#212B52] mb-1">Durée des travaux</label>
                <input type="text" name="duration" form="project-form" value="{{ old('duration') }}"
                       placeholder="ex: 8 mois"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
            </div>
        </div>

        {{-- Image de couverture --}}
        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5 space-y-3">
            <h3 class="text-sm font-semibold text-[#212B52]">Image de couverture</h3>
            <div id="cover-preview" class="hidden aspect-video bg-gray-50 rounded-lg overflow-hidden">
                <img id="cover-img" src="" class="w-full h-full object-cover">
            </div>
            <input type="file" name="cover_image" form="project-form" accept="image/*" id="cover-input"
                   class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#D15031]/10 file:text-[#D15031] hover:file:bg-green-100">
        </div>

    </div>

</div>

<script>
    // Preview image de couverture
    document.getElementById('cover-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('cover-img').src = e.target.result;
                document.getElementById('cover-preview').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>

@endsection
