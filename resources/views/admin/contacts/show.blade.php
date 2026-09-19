@extends('admin.layout')
@section('title', 'Message de ' . $contact->name)

@section('content')
<div class="max-w-2xl">
    <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-6">
        <div class="grid grid-cols-2 gap-4 mb-6 pb-6 border-b border-gray-100">
            <div>
                <p class="text-xs text-gray-400 mb-1">Nom</p>
                <p class="text-sm font-medium text-[#212B52]">{{ $contact->name }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Email</p>
                <p class="text-sm text-[#212B52]">{{ $contact->email }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Téléphone</p>
                <p class="text-sm text-[#212B52]">{{ $contact->phone ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Date</p>
                <p class="text-sm text-[#212B52]">{{ $contact->created_at->format('d/m/Y à H:i') }}</p>
            </div>
        </div>
        @if($contact->subject)
        <div class="mb-4">
            <p class="text-xs text-gray-400 mb-1">Sujet</p>
            <p class="text-sm font-medium text-[#212B52]">{{ $contact->subject }}</p>
        </div>
        @endif
        <div>
            <p class="text-xs text-gray-400 mb-2">Message</p>
            <p class="text-sm text-[#212B52] leading-relaxed">{{ $contact->message }}</p>
        </div>
    </div>

    <div class="flex items-center gap-3 mt-4">
        <a href="mailto:{{ $contact->email }}"
           class="bg-[#D15031] text-white text-sm px-5 py-2 rounded-lg hover:bg-[#b8442a]">
            <i class="fa-solid fa-reply mr-1"></i> Répondre
        </a>
        <a href="{{ route('admin.contacts.index') }}" class="text-sm text-gray-500 hover:text-[#212B52]">← Retour</a>
    </div>
</div>
@endsection
