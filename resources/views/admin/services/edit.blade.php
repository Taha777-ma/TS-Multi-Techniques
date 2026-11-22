@extends('admin.layout')
@section('title', 'Modifier le service')

@section('content')
<form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data" id="service-form">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2">
            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Titre *</label>
                    <input type="text" name="title" value="{{ old('title', $service->title) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Sous-titre</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $service->subtitle) }}"
                           placeholder="ex: Le socle de votre projet"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    @error('subtitle') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Description</label>
                    <textarea name="description" rows="6"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('description', $service->description) }}</textarea>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="bg-[#D15031] text-white text-sm px-6 py-2.5 rounded-lg hover:bg-[#b8442a]">
                    Enregistrer
                </button>
                <a href="{{ route('admin.services.index') }}" class="text-sm text-gray-500">Annuler</a>
            </div>
        </div>

        <div class="space-y-4">
            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5 space-y-4">
                <h3 class="text-sm font-semibold text-[#212B52]">Image de couverture</h3>
                <div id="image-preview" class="relative {{ $service->image ? '' : 'hidden' }}">
                    <div class="w-full h-40 rounded-lg overflow-hidden mb-3">
                        <img id="image-img" src="{{ $service->image ? Storage::url($service->image) : '' }}" class="w-full h-full object-cover">
                    </div>
                    @if($service->image)
                    <button type="button"
                            onclick="deleteServiceImage('{{ route('admin.services.image.destroy', $service) }}')"
                            class="absolute top-2 right-2 w-7 h-7 rounded-full bg-black/60 text-white flex items-center justify-center hover:bg-red-500 transition-colors duration-200">
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </button>
                    @endif
                </div>
                <div id="image-placeholder" class="w-full h-40 rounded-lg bg-[#F9F7F0] border border-dashed border-gray-300 flex items-center justify-center mb-3 {{ $service->image ? 'hidden' : '' }}">
                    <i class="fa-solid fa-image text-3xl text-gray-300"></i>
                </div>
                <input type="file" name="image" accept="image/*" id="image-input"
                       class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#D15031]/10 file:text-[#D15031] hover:file:bg-green-100">
            </div>

            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-semibold text-[#212B52] mb-3">Ordre d'affichage</h3>
                <input type="number" name="order" value="{{ old('order', $service->order) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
            </div>

            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5">
                <label class="flex items-center gap-2 text-sm text-[#212B52]">
                    <input type="checkbox" name="is_active" value="1" {{ $service->is_active ? 'checked' : '' }}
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
