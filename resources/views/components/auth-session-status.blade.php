@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-[#7A7F5D]']) }}>
        {{ $status }}
    </div>
@endif
