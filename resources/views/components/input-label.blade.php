@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-sm text-[#101310]']) }}>
    {{ $value ?? $slot }}
</label>
