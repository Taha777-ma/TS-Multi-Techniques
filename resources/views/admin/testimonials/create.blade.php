@extends('admin.layout')
@section('title', 'Nouveau témoignage')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2">
        <form method="POST" action="{{ route('admin.testimonials.store') }}" id="testimonial-form">
            @csrf
            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Nom du client *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Témoignage *</label>
                    <textarea name="content" rows="8" required
                              placeholder="Écrivez le témoignage du client ici..."
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('content') }}</textarea>
                    @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="bg-[#D15031] text-white text-sm px-6 py-2.5 rounded-lg hover:bg-[#b8442a]">
                    Créer
                </button>
                <a href="{{ route('admin.testimonials.index') }}" class="text-sm text-gray-500">Annuler</a>
            </div>
        </form>
    </div>

    <div class="space-y-4">
        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5 space-y-4">
            <h3 class="text-sm font-semibold text-[#212B52]">Paramètres</h3>
            <div>
                <label class="block text-sm font-medium text-[#212B52] mb-2">Note</label>
                <div class="flex gap-2">
                    @foreach([5,4,3,2,1] as $star)
                    <label class="cursor-pointer">
                        <input type="radio" name="rating" form="testimonial-form" value="{{ $star }}"
                               {{ old('rating', 5) == $star ? 'checked' : '' }} class="hidden peer">
                        <i class="fa-solid fa-star text-xl peer-checked:text-yellow-400 text-gray-200 hover:text-yellow-300 transition-colors"></i>
                    </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#212B52] mb-1">Statut</label>
                <select name="status" form="testimonial-form" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    <option value="approved">Approuvé</option>
                    <option value="pending">En attente</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#212B52] mb-1">Ordre d'affichage</label>
                <input type="number" name="order" value="{{ old('order', 0) }}" form="testimonial-form"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                <p class="text-xs text-gray-400 mt-1">0 = premier affiché</p>
            </div>
        </div>
    </div>

</div>
@endsection
