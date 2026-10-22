@props(['title' => null, 'icon' => null, 'class' => ''])

<div class="bg-white rounded-xl shadow-sm border border-gray-200 {{ $class }}">
    @if($title || $icon)
        <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
            @if($icon)
                <i class="{{ $icon }} text-gold"></i>
            @endif
            @if($title)
                <h3 class="font-heading text-lg font-semibold text-primary">{{ $title }}</h3>
            @endif
        </div>
    @endif
    <div class="p-6">
        {{ $slot }}
    </div>
</div>
