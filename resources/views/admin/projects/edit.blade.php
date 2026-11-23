@extends('admin.layout')
@section('title', 'Modifier le projet')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Formulaire principal --}}
    <div class="lg:col-span-2">
        <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data" id="project-form">
            @csrf @method('PUT')

            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-6 space-y-5">

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Titre *</label>
                    <input type="text" name="title" value="{{ old('title', $project->title) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Résumé</label>
                    <textarea name="excerpt" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('excerpt', $project->excerpt) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Description complète</label>
                    <textarea name="description" rows="8"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('description', $project->description) }}</textarea>
                </div>

                {{-- Galerie existante --}}
                @if($project->images->count() > 0)
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-2">Photos actuelles</label>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($project->images as $img)
                        <div class="relative group">
                            <img src="{{ Storage::url($img->image_path) }}"
                                 class="w-full aspect-square object-cover rounded-lg">
                            <button type="button"
                                    onclick="deleteProjectImage('{{ route('admin.projects.images.destroy', [$project, $img]) }}')"
                                    class="absolute top-1 right-1 w-6 h-6 rounded-full bg-black/60 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200 hover:bg-red-500">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                        </div>
                        @endforeach
                        <script>
                            function deleteProjectImage(url) {
                                if (!confirm('Supprimer cette photo ?')) return;

                                fetch(url, {
                                    method: 'DELETE',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    },
                                }).finally(() => {
                                    window.location.reload();
                                });
                            }
                        </script>
                    </div>
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Ajouter des photos</label>
                    <input type="file" name="images[]" accept="image/*" multiple
                           class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#D15031]/10 file:text-[#D15031] hover:file:bg-green-100">
                    <p class="text-xs text-gray-400 mt-1">Les nouvelles photos s'ajouteront à la galerie existante.</p>
                </div>

            </div>

            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="bg-[#D15031] text-white text-sm px-6 py-2.5 rounded-lg hover:bg-[#b8442a]">
                    Sauvegarder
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
                    <option value="published" {{ $project->status === 'published' ? 'selected' : '' }}>Publié</option>
                    <option value="draft" {{ $project->status === 'draft' ? 'selected' : '' }}>Brouillon</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#212B52] mb-1">Catégorie</label>
                <select name="category_id" form="project-form" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    <option value="">— Aucune —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $project->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" name="is_featured" id="is_featured" form="project-form" value="1"
                       {{ $project->is_featured ? 'checked' : '' }} class="w-4 h-4 text-[#D15031] rounded">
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
                <input type="text" name="client" form="project-form" value="{{ old('client', $project->client ?? 'TS Multi-Techniques') }}"
                       placeholder="TS Multi-Techniques"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
            </div>

            <div>
                <label class="block text-xs font-medium text-[#212B52] mb-1">Localisation</label>
                <input type="text" name="location" form="project-form" value="{{ old('location', $project->location ?? 'Marrakech, Maroc') }}"
                       placeholder="ex: Marrakech, Maroc"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-[#212B52] mb-1">Année</label>
                    <input type="text" name="year" form="project-form" value="{{ old('year', $project->year ?? date('Y')) }}"
                           placeholder="ex: 2026"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#212B52] mb-1">Superficie</label>
                    <input type="text" name="surface" form="project-form" value="{{ old('surface', $project->surface) }}"
                           placeholder="ex: 450 m²"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-[#212B52] mb-1">Durée des travaux</label>
                <input type="text" name="duration" form="project-form" value="{{ old('duration', $project->duration) }}"
                       placeholder="ex: 8 mois"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
            </div>
        </div>

        {{-- Image de couverture --}}
        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5 space-y-3">
            <h3 class="text-sm font-semibold text-[#212B52]">Image de couverture</h3>
            @if($project->cover_url)
                <div class="aspect-video bg-gray-50 rounded-lg overflow-hidden">
                    <img id="cover-img" src="{{ $project->cover_url }}"
                         class="w-full h-full object-cover">
                </div>
                @unless($project->cover_image)
                    <p class="text-xs text-amber-600">Aperçu via la galerie — uploadez une couverture dédiée si besoin.</p>
                @endunless
            @else
                <div id="cover-preview" class="hidden aspect-video bg-gray-50 rounded-lg overflow-hidden">
                    <img id="cover-img" src="" class="w-full h-full object-cover">
                </div>
            @endif
            <input type="file" name="cover_image" form="project-form" accept="image/*" id="cover-input"
                   class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#D15031]/10 file:text-[#D15031] hover:file:bg-green-100">
            @if($project->cover_image)
                <p class="text-xs text-gray-400">Sélectionnez une nouvelle image pour remplacer.</p>
            @endif
        </div>

        {{-- Infos projet --}}
        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5">
            <h3 class="text-sm font-semibold text-[#212B52] mb-3">Informations</h3>
            <ul class="space-y-2 text-xs text-gray-500">
                <li class="flex justify-between">
                    <span>Créé le</span>
                    <span class="font-medium text-[#212B52]">{{ $project->created_at->format('d/m/Y') }}</span>
                </li>
                <li class="flex justify-between">
                    <span>Modifié le</span>
                    <span class="font-medium text-[#212B52]">{{ $project->updated_at->format('d/m/Y') }}</span>
                </li>
                <li class="flex justify-between">
                    <span>Photos galerie</span>
                    <span class="font-medium text-[#212B52]">{{ $project->images->count() }}</span>
                </li>
            </ul>
        </div>

    </div>

</div>

<script>
    document.getElementById('cover-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('cover-img');
                const preview = document.getElementById('cover-preview');
                img.src = e.target.result;
                if (preview) preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>

@endsection
