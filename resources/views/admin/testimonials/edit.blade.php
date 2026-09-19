@extends('admin.layout')
@section('title', 'Modifier le témoignage')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2">
        <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" id="testimonial-form">
            @csrf @method('PUT')
            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Nom du client *</label>
                    <input type="text" name="name" value="{{ old('name', $testimonial->name) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Témoignage *</label>
                    <textarea name="content" rows="8" required
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ old('content', $testimonial->content) }}</textarea>
                </div>
            </div>
            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="bg-[#D15031] text-white text-sm px-6 py-2.5 rounded-lg hover:bg-[#b8442a]">
                    Sauvegarder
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
                               {{ old('rating', $testimonial->rating) == $star ? 'checked' : '' }} class="hidden peer">
                        <i class="fa-solid fa-star text-xl peer-checked:text-yellow-400 text-gray-200 hover:text-yellow-300 transition-colors"></i>
                    </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#212B52] mb-1">Statut</label>
                <select name="status" form="testimonial-form" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    <option value="approved" {{ $testimonial->status === 'approved' ? 'selected' : '' }}>Approuvé</option>
                    <option value="pending" {{ $testimonial->status === 'pending' ? 'selected' : '' }}>En attente</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#212B52] mb-1">Ordre d'affichage</label>
                <input type="number" name="order" form="testimonial-form" value="{{ old('order', $testimonial->order) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
            </div>
        </div>

        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5">
            <h3 class="text-sm font-semibold text-[#212B52] mb-3">Informations</h3>
            <ul class="space-y-2 text-xs text-gray-500">
                <li class="flex justify-between">
                    <span>Créé le</span>
                    <span class="font-medium text-[#212B52]">{{ $testimonial->created_at->format('d/m/Y') }}</span>
                </li>
                <li class="flex justify-between">
                    <span>Modifié le</span>
                    <span class="font-medium text-[#212B52]">{{ $testimonial->updated_at->format('d/m/Y') }}</span>
                </li>
            </ul>
        </div>
    </div>

</div>
@endsection
