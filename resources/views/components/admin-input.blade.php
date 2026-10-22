@props(['label' => null, 'name' => null, 'type' => 'text', 'value' => null, 'placeholder' => null, 'required' => false, 'disabled' => false])

<div class="mb-4">
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-1">
            {{ $label }}
            @if($required)<span class="text-red-500">*</span>@endif
        </label>
    @endif
    @if($type === 'textarea')
        <textarea
            name="{{ $name }}"
            id="{{ $name }}"
            rows="4"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['class' => 'w-full rounded-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm']) }}
        >{{ old($name, $value) ?: $slot }}</textarea>
    @elseif($type === 'select')
        <select
            name="{{ $name }}"
            id="{{ $name }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            {{ $attributes->merge(['class' => 'w-full rounded-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm']) }}
        >
            {{ $slot }}
        </select>
    @else
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $name }}"
            value="{{ old($name, $value) }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['class' => 'w-full rounded-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm']) }}
        />
    @endif
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
