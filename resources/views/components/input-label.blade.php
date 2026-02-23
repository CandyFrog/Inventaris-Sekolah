@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-serif font-bold text-sm text-[#2F4F4F] tracking-wide mb-1']) }}>
    {{ $value ?? $slot }}
</label>
