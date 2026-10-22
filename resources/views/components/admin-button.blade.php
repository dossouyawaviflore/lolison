@props(['type' => 'button', 'variant' => 'primary', 'size' => 'md', 'href' => null, 'icon' => null])

@php
    $base = 'inline-flex items-center justify-center font-medium rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2';
    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-6 py-3 text-base',
    ];
    $variants = [
        'primary' => 'bg-gold text-primary hover:bg-gold-hover focus:ring-gold shadow-sm',
        'secondary' => 'bg-primary text-white hover:bg-primary-light focus:ring-primary',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500',
        'ghost' => 'bg-gray-100 text-gray-700 hover:bg-gray-200 focus:ring-gray-500',
        'success' => 'bg-green-600 text-white hover:bg-green-700 focus:ring-green-500',
    ];
    $classes = $base . ' ' . $sizes[$size] . ' ' . $variants[$variant];
@endphp

@if($href)
    <a href="{{ $href }}" class="{{ $classes }}">
        @if($icon)<i class="{{ $icon }} mr-2"></i>@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" class="{{ $classes }}" {{ $attributes }}>
        @if($icon)<i class="{{ $icon }} mr-2"></i>@endif
        {{ $slot }}
    </button>
@endif
