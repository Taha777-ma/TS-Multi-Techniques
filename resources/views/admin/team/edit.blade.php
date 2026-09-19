@extends('admin.layout')
@section('title', 'Modifier le membre')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2">
        <form method="POST" action="{{ route('admin.team.update', $team) }}" enctype="multipart/form-data" id="team-form">
            @csrf @method('PUT')
            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-6 space-y-5">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-[#212B52] mb-1">Nom *</label>
                        <input type="text" name="name" value="{{ old('name', $team->name) }}" required
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#212B52] mb-1">Poste *</label>
                        <input type="text" name="role" value="{{ old('role', $team->role) }}" required
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Biographie</label>
                    <textarea name="bio" rows="8"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('bio', $team->bio) }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-[#212B52] mb-1">
                            <i class="fa-brands fa-instagram text-pink-500 mr-1"></i> Instagram
                        </label>
                        <input type="url" name="instagram" value="{{ old('instagram', $team->instagram) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#212B52] mb-1">
                            <i class="fa-brands fa-linkedin text-blue-600 mr-1"></i> LinkedIn
                        </label>
                        <input type="url" name="linkedin" value="{{ old('linkedin', $team->linkedin) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="bg-[#D15031] text-white text-sm px-6 py-2.5 rounded-lg hover:bg-[#b8442a]">
                    Sauvegarder
                </button>
                <a href="{{ route('admin.team.index') }}" class="text-sm text-gray-500">Annuler</a>
            </div>
        </form>
    </div>

    <div class="space-y-4">
        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5 space-y-4">
            <h3 class="text-sm font-semibold text-[#212B52]">Photo</h3>
            @if($team->photo)
                <div class="w-32 h-32 rounded-full overflow-hidden mx-auto">
                    <img id="photo-img" src="{{ Storage::url($team->photo) }}" class="w-full h-full object-cover">
                </div>
                <p class="text-xs text-gray-400 text-center">Sélectionnez pour remplacer</p>
            @else
                <div id="photo-placeholder" class="w-32 h-32 rounded-full bg-[#F9F7F0] flex items-center justify-center mx-auto">
                    <i class="fa-solid fa-user text-3xl text-gray-300"></i>
                </div>
                <div id="photo-preview" class="hidden">
                    <div class="w-32 h-32 rounded-full overflow-hidden mx-auto">
                        <img id="photo-img" src="" class="w-full h-full object-cover">
                    </div>
                </div>
            @endif
            <input type="file" name="photo" form="team-form" accept="image/*" id="photo-input"
                   class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#D15031]/10 file:text-[#D15031] hover:file:bg-green-100">
        </div>

        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5 space-y-3">
            <h3 class="text-sm font-semibold text-[#212B52]">Ordre d'affichage</h3>
            <input type="number" name="order" form="team-form" value="{{ old('order', $team->order) }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
        </div>

        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5">
            <h3 class="text-sm font-semibold text-[#212B52] mb-3">Informations</h3>
            <ul class="space-y-2 text-xs text-gray-500">
                <li class="flex justify-between">
                    <span>Créé le</span>
                    <span class="font-medium text-[#212B52]">{{ $team->created_at->format('d/m/Y') }}</span>
                </li>
                <li class="flex justify-between">
                    <span>Modifié le</span>
                    <span class="font-medium text-[#212B52]">{{ $team->updated_at->format('d/m/Y') }}</span>
                </li>
            </ul>
        </div>
    </div>

</div>

<script>
    document.getElementById('photo-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('photo-img');
                const preview = document.getElementById('photo-preview');
                const placeholder = document.getElementById('photo-placeholder');
                img.src = e.target.result;
                if (preview) preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
