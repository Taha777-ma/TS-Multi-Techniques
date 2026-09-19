@extends('admin.layout')
@section('title', 'Nouveau membre')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2">
        <form method="POST" action="{{ route('admin.team.store') }}" enctype="multipart/form-data" id="team-form">
            @csrf
            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-6 space-y-5">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-[#212B52] mb-1">Nom *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#212B52] mb-1">Poste *</label>
                        <input type="text" name="role" value="{{ old('role') }}" required
                               placeholder="ex: Architecte paysagiste"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                        @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Biographie</label>
                    <textarea name="bio" rows="8"
                              placeholder="Décrivez le parcours et l'expertise de ce membre..."
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('bio') }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-[#212B52] mb-1">
                            <i class="fa-brands fa-instagram text-pink-500 mr-1"></i> Instagram
                        </label>
                        <input type="url" name="instagram" value="{{ old('instagram') }}"
                               placeholder="https://instagram.com/..."
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#212B52] mb-1">
                            <i class="fa-brands fa-linkedin text-blue-600 mr-1"></i> LinkedIn
                        </label>
                        <input type="url" name="linkedin" value="{{ old('linkedin') }}"
                               placeholder="https://linkedin.com/in/..."
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="bg-[#D15031] text-white text-sm px-6 py-2.5 rounded-lg hover:bg-[#b8442a]">
                    Créer le membre
                </button>
                <a href="{{ route('admin.team.index') }}" class="text-sm text-gray-500">Annuler</a>
            </div>
        </form>
    </div>

    <div class="space-y-4">
        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5 space-y-4">
            <h3 class="text-sm font-semibold text-[#212B52]">Photo</h3>
            <div id="photo-preview" class="hidden">
                <div class="w-32 h-32 rounded-full overflow-hidden mx-auto mb-3">
                    <img id="photo-img" src="" class="w-full h-full object-cover">
                </div>
            </div>
            <div id="photo-placeholder" class="w-32 h-32 rounded-full bg-[#F9F7F0] flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-user text-3xl text-gray-300"></i>
            </div>
            <input type="file" name="photo" form="team-form" accept="image/*" id="photo-input"
                   class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#D15031]/10 file:text-[#D15031] hover:file:bg-green-100">
            <p class="text-xs text-gray-400 text-center">Format recommandé : carré, min 400x400px</p>
        </div>

        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5">
            <h3 class="text-sm font-semibold text-[#212B52] mb-3">Ordre d'affichage</h3>
            <input type="number" name="order" form="team-form" value="{{ old('order', 0) }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
            <p class="text-xs text-gray-400 mt-1">0 = premier affiché</p>
        </div>
    </div>

</div>

<script>
    document.getElementById('photo-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photo-img').src = e.target.result;
                document.getElementById('photo-preview').classList.remove('hidden');
                document.getElementById('photo-placeholder').classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
