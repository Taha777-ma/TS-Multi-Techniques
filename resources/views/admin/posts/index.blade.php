@extends('admin.layout')
@section('title', 'Blog')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500">{{ $posts->total() }} article(s) au total</p>
    <a href="{{ route('admin.posts.create') }}"
       class="bg-[#D15031] text-white text-sm px-4 py-2 rounded-lg hover:bg-[#b8442a]">
        + Nouvel article
    </a>
</div>

<div class="bg-[#F9F7F0] rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Article</th>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Statut</th>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Date</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($posts as $post)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3">
                    <p class="font-medium text-[#212B52]">{{ $post->title }}</p>
                    <p class="text-xs text-gray-400">{{ $post->user->name }}</p>
                </td>
                <td class="px-5 py-3 text-gray-500">{{ $post->category?->name ?? '—' }}</td>
                <td class="px-5 py-3">
                    @if($post->status === 'published')
                        <span class="bg-green-100 text-[#D15031] text-xs px-2 py-1 rounded-full">Publié</span>
                    @else
                        <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded-full">Brouillon</span>
                    @endif
                </td>
                <td class="px-5 py-3 text-gray-400 text-xs">{{ $post->created_at->format('d/m/Y') }}</td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2 justify-end">
                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-gray-400 hover:text-[#D15031]">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}"
                              onsubmit="return confirm('Supprimer cet article ?')">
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
                <td colspan="5" class="px-5 py-8 text-center text-gray-400">
                    Aucun article pour l'instant.
                    <a href="{{ route('admin.posts.create') }}" class="text-[#D15031] hover:underline ml-1">Créer le premier →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($posts->hasPages())
    <div class="px-5 py-3 border-t border-gray-100">{{ $posts->links() }}</div>
    @endif
</div>
@endsection
