@extends('admin.layout')
@section('title', 'Modifier l\'article')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2">
        <form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data" id="post-form">
            @csrf @method('PUT')
            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Titre *</label>
                    <input type="text" name="title" value="{{ old('title', $post->title) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Résumé</label>
                    <textarea name="excerpt" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Contenu *</label>
                    <textarea name="content" rows="15" required
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('content', $post->content) }}</textarea>
                </div>
                <div class="border-t border-gray-100 pt-4">
                    <p class="text-xs font-medium text-gray-500 uppercase mb-3">SEO</p>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-[#212B52] mb-1">Meta titre</label>
                            <input type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#212B52] mb-1">Meta description</label>
                            <textarea name="meta_description" rows="2"
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('meta_description', $post->meta_description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="bg-[#D15031] text-white text-sm px-6 py-2.5 rounded-lg hover:bg-[#b8442a]">
                    Sauvegarder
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
                    <option value="draft" {{ $post->status === 'draft' ? 'selected' : '' }}>Brouillon</option>
                    <option value="published" {{ $post->status === 'published' ? 'selected' : '' }}>Publié</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#212B52] mb-1">Catégorie</label>
                <select name="category_id" form="post-form" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    <option value="">— Aucune —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $post->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5 space-y-3">
            <h3 class="text-sm font-semibold text-[#212B52]">Image de couverture</h3>
            @if($post->cover_image)
                <div class="aspect-video bg-gray-50 rounded-lg overflow-hidden">
                    <img id="cover-img" src="{{ Storage::url($post->cover_image) }}"
                         class="w-full h-full object-cover">
                </div>
            @else
                <div id="cover-preview" class="hidden aspect-video bg-gray-50 rounded-lg overflow-hidden">
                    <img id="cover-img" src="" class="w-full h-full object-cover">
                </div>
            @endif
            <input type="file" name="cover_image" form="post-form" accept="image/*" id="cover-input"
                   class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#D15031]/10 file:text-[#D15031] hover:file:bg-green-100">
            @if($post->cover_image)
                <p class="text-xs text-gray-400">Sélectionnez pour remplacer.</p>
            @endif
        </div>

        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5">
            <h3 class="text-sm font-semibold text-[#212B52] mb-3">Informations</h3>
            <ul class="space-y-2 text-xs text-gray-500">
                <li class="flex justify-between">
                    <span>Créé le</span>
                    <span class="font-medium text-[#212B52]">{{ $post->created_at->format('d/m/Y') }}</span>
                </li>
                <li class="flex justify-between">
                    <span>Publié le</span>
                    <span class="font-medium text-[#212B52]">{{ $post->published_at?->format('d/m/Y') ?? '—' }}</span>
                </li>
                <li class="flex justify-between">
                    <span>Auteur</span>
                    <span class="font-medium text-[#212B52]">{{ $post->user->name }}</span>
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
