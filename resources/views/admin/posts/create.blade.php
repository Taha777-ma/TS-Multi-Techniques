@extends('admin.layout')
@section('title', 'Nouvel article')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2">
        <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data" id="post-form">
            @csrf
            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Titre *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Résumé</label>
                    <textarea name="excerpt" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('excerpt') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Contenu *</label>
                    <textarea name="content" rows="15" required
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('content') }}</textarea>
                    @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="border-t border-gray-100 pt-4">
                    <p class="text-xs font-medium text-gray-500 uppercase mb-3">SEO</p>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-[#212B52] mb-1">Meta titre</label>
                            <input type="text" name="meta_title" value="{{ old('meta_title') }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#212B52] mb-1">Meta description</label>
                            <textarea name="meta_description" rows="2"
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('meta_description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="bg-[#D15031] text-white text-sm px-6 py-2.5 rounded-lg hover:bg-[#b8442a]">
                    Créer l'article
                </button>
                <a href="{{ route('admin.posts.index') }}" class="text-sm text-gray-500">Annuler</a>
            </div>
        </form>
    </div>

    <div class="space-y-4">
        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5 space-y-4">
            <h3 class="text-sm font-semibold text-[#212B52]">Paramètres</h3>
            <div>
                <label class="block text-sm font-medium text-[#212B52] mb-1">Statut</label>
                <select name="status" form="post-form" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    <option value="draft">Brouillon</option>
                    <option value="published">Publié</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#212B52] mb-1">Catégorie</label>
                <select name="category_id" form="post-form" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    <option value="">— Aucune —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5 space-y-3">
            <h3 class="text-sm font-semibold text-[#212B52]">Image de couverture</h3>
            <div id="cover-preview" class="hidden aspect-video bg-gray-50 rounded-lg overflow-hidden">
                <img id="cover-img" src="" class="w-full h-full object-cover">
            </div>
            <input type="file" name="cover_image" form="post-form" accept="image/*" id="cover-input"
                   class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#D15031]/10 file:text-[#D15031] hover:file:bg-green-100">
        </div>
    </div>

</div>

<script>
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
