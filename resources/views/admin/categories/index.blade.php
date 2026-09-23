@extends('admin.layout')
@section('title', 'Catégories')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500">{{ $categories->total() }} catégorie(s)</p>
    <a href="{{ route('admin.categories.create') }}"
       class="bg-[#D15031] text-white text-sm px-4 py-2 rounded-lg hover:bg-[#b8442a]">
        + Nouvelle catégorie
    </a>
</div>

<div class="bg-[#F9F7F0] rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Nom</th>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Slug</th>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Type</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($categories as $category)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-[#212B52]">{{ $category->name }}</td>
                <td class="px-5 py-3 text-gray-400 font-mono text-xs">{{ $category->slug }}</td>
                <td class="px-5 py-3">
                    @if($category->type === 'blog')
                        <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">Blog</span>
                    @else
                        <span class="bg-[#D15031]/10 text-[#D15031] text-xs px-2 py-1 rounded-full">Projet</span>
                    @endif
                </td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2 justify-end">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="text-gray-400 hover:text-[#D15031]">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                              onsubmit="return confirm('Supprimer cette catégorie ?')">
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
                <td colspan="4" class="px-5 py-8 text-center text-gray-400">
                    Aucune catégorie.
                    <a href="{{ route('admin.categories.create') }}" class="text-[#D15031] hover:underline ml-1">Créer →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
