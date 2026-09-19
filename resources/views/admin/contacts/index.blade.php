@extends('admin.layout')
@section('title', 'Messages')

@section('content')
<div class="bg-[#F9F7F0] rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Expéditeur</th>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Sujet</th>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Statut</th>
                <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase">Date</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($contacts as $contact)
            <tr class="hover:bg-gray-50 {{ $contact->status === 'unread' ? 'font-medium' : '' }}">
                <td class="px-5 py-3">
                    <p class="text-[#212B52]">{{ $contact->name }}</p>
                    <p class="text-xs text-gray-400">{{ $contact->email }}</p>
                </td>
                <td class="px-5 py-3 text-gray-600">{{ $contact->subject ?? '—' }}</td>
                <td class="px-5 py-3">
                    @if($contact->status === 'unread')
                        <span class="bg-red-100 text-red-600 text-xs px-2 py-1 rounded-full">Non lu</span>
                    @else
                        <span class="bg-[#F9F7F0] text-gray-500 text-xs px-2 py-1 rounded-full">Lu</span>
                    @endif
                </td>
                <td class="px-5 py-3 text-gray-400 text-xs">{{ $contact->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2 justify-end">
                        <a href="{{ route('admin.contacts.show', $contact) }}" class="text-gray-400 hover:text-[#D15031]">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}"
                              onsubmit="return confirm('Supprimer ce message ?')">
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
                <td colspan="5" class="px-5 py-8 text-center text-gray-400">Aucun message pour l'instant.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($contacts->hasPages())
    <div class="px-5 py-3 border-t border-gray-100">{{ $contacts->links() }}</div>
    @endif
</div>
@endsection
