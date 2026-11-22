@extends('admin.layout')
@section('title', 'Services')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500">{{ $services->total() }} service(s)</p>
    <a href="{{ route('admin.services.create') }}"
       class="bg-[#D15031] text-white text-sm px-4 py-2 rounded-lg hover:bg-[#b8442a]">
        + Nouveau service
    </a>
</div>

<div class="bg-[#F9F7F0] rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Service</th>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Statut</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($services as $service)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        @if($service->image)
                            <img src="{{ Storage::url($service->image) }}" class="w-9 h-9 rounded-lg object-cover">
                        @else
                            <div class="w-9 h-9 rounded-lg bg-green-100 flex items-center justify-center text-[#D15031]">
                                <i class="fa-solid {{ $service->icon ?? 'fa-briefcase' }}"></i>
                            </div>
                        @endif
                        <p class="font-medium text-[#212B52]">{{ $service->title }}</p>
                        @if($service->subtitle)
                            <p class="text-xs text-gray-400">{{ $service->subtitle }}</p>
                        @endif
                    </div>
                </td>
                <td class="px-5 py-3">
                    @if($service->is_active)
                        <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">Publié</span>
                    @else
                        <span class="text-xs bg-gray-100 text-gray-500 px-2 py-1 rounded-full">Masqué</span>
                    @endif
                </td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2 justify-end">
                        <a href="{{ route('admin.services.edit', $service) }}" class="text-gray-400 hover:text-[#D15031]">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}"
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
                <td colspan="3" class="px-5 py-8 text-center text-gray-400">Aucun service.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
