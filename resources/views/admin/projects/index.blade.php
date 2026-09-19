@extends('admin.layout')
@section('title', 'Projets')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500">{{ $projects->total() }} projet(s) au total</p>
    <a href="{{ route('admin.projects.create') }}"
       class="bg-[#D15031] text-white text-sm px-4 py-2 rounded-lg hover:bg-[#b8442a]">
        + Nouveau projet
    </a>
</div>

<div class="bg-[#F9F7F0] rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Projet</th>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Statut</th>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Date</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($projects as $project)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        @if($project->cover_url)
                            <img src="{{ $project->cover_url }}"
                                 class="w-10 h-10 rounded-lg object-cover">
                        @else
                            <div class="w-10 h-10 rounded-lg bg-[#D15031]/10 flex items-center justify-center">
                                <i class="fa-solid fa-building text-[#D15031]/50"></i>
                            </div>
                        @endif
                        <div>
                            <p class="font-medium text-[#212B52]">{{ $project->title }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-3 text-gray-500">{{ $project->category?->name ?? '—' }}</td>
                <td class="px-5 py-3">
                    @if($project->status === 'published')
                        <span class="bg-green-100 text-[#D15031] text-xs px-2 py-1 rounded-full">Publié</span>
                    @else
                        <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded-full">Brouillon</span>
                    @endif
                </td>
                <td class="px-5 py-3 text-gray-400 text-xs">{{ $project->created_at->format('d/m/Y') }}</td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2 justify-end">
                        <a href="{{ route('admin.projects.edit', $project) }}"
                           class="text-gray-400 hover:text-[#D15031]">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}"
                              onsubmit="return confirm('Supprimer ce projet ?')">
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
                    Aucun projet pour l'instant.
                    <a href="{{ route('admin.projects.create') }}" class="text-[#D15031] hover:underline ml-1">Créer le premier →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($projects->hasPages())
    <div class="px-5 py-3 border-t border-gray-100">
        {{ $projects->links() }}
    </div>
    @endif
</div>
@endsection
