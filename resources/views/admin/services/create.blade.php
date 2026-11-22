@extends('admin.layout')
@section('title', 'Nouveau service')

@section('content')
<form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data" id="service-form">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2">
            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Titre *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           placeholder="ex: Construction de villas"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Sous-titre</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle') }}"
                           placeholder="ex: Le socle de votre projet"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    @error('subtitle') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Description</label>
                    <textarea name="description" rows="6"
                              placeholder="Décrivez ce service en détail..."
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="bg-[#D15031] text-white text-sm px-6 py-2.5 rounded-lg hover:bg-[#b8442a]">
                    Créer le service
                </button>
                <a href="{{ route('admin.services.index') }}" class="text-sm text-gray-500">Annuler</a>
            </div>
        </div>

        <div class="space-y-4">
            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5 space-y-4">
                <h3 class="text-sm font-semibold text-[#212B52]">Image de couverture</h3>
                <div id="image-preview" class="hidden">
                    <div class="w-full h-40 rounded-lg overflow-hidden mb-3">
                        <img id="image-img" src="" class="w-full h-full object-cover">
                    </div>
                </div>
                <div id="image-placeholder" class="w-full h-40 rounded-lg bg-[#F9F7F0] border border-dashed border-gray-300 flex items-center justify-center mb-3">
                    <i class="fa-solid fa-image text-3xl text-gray-300"></i>
                </div>
                <input type="file" name="image" accept="image/*" id="image-input"
                       class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#D15031]/10 file:text-[#D15031] hover:file:bg-green-100">
            </div>

            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-semibold text-[#212B52] mb-3">Ordre d'affichage</h3>
                <input type="number" name="order" value="{{ old('order', 0) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                <p class="text-xs text-gray-400 mt-1">0 = premier affiché</p>
            </div>

            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5">
                <label class="flex items-center gap-2 text-sm text-[#212B52]">
                    <input type="checkbox" name="is_active" value="1" checked
                           class="rounded border-gray-300 text-[#D15031] focus:ring-[#D15031]">
                    Publier ce service
                </label>
            </div>
        </div>

    </div>
</form>

<script>
    document.getElementById('image-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('image-img').src = e.target.result;
                document.getElementById('image-preview').classList.remove('hidden');
                document.getElementById('image-placeholder').classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
