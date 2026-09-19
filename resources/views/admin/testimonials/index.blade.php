@extends('admin.layout')
@section('title', 'Témoignages')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500">{{ $testimonials->total() }} témoignage(s)</p>
    <a href="{{ route('admin.testimonials.create') }}"
       class="bg-[#D15031] text-white text-sm px-4 py-2 rounded-lg hover:bg-[#b8442a]">
        + Nouveau témoignage
    </a>
</div>
<div class="bg-[#F9F7F0] rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Client</th>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Note</th>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Statut</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($testimonials as $testimonial)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3">
                    <p class="font-medium text-[#212B52]">{{ $testimonial->name }}</p>
                    <p class="text-xs text-gray-400">{{ Str::limit($testimonial->content, 60) }}</p>
                </td>
                <td class="px-5 py-3 text-yellow-500">
                    @for($i = 0; $i < $testimonial->rating; $i++) ★ @endfor
                </td>
                <td class="px-5 py-3">
                    @if($testimonial->status === 'approved')
                        <span class="bg-green-100 text-[#D15031] text-xs px-2 py-1 rounded-full">Approuvé</span>
                    @else
                        <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded-full">En attente</span>
                    @endif
                </td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2 justify-end">
                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="text-gray-400 hover:text-[#D15031]">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}"
                              onsubmit="return confirm('Supprimer ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-gray-400 hover:text-red-500">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-5 py-8 text-center text-gray-400">Aucun témoignage.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
