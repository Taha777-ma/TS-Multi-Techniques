@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-[#1E1E1C]']) }}>
    {{ $value ?? $slot }}
</label>
