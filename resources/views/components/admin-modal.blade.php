@props(['id' => 'modal', 'title' => null, 'maxWidth' => 'lg'])

@php
    $maxWidths = [
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
    ];
@endphp

<div x-data="{ show: false }" x-on:open-modal.window="if ($event.detail === '{{ $id }}') show = true" x-on:close-modal.window="show = false" x-show="show" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div x-show="show" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/50"></div>
        <div x-show="show" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4" class="relative bg-white rounded-xl shadow-xl {{ $maxWidths[$maxWidth] }} w-full p-6">
            @if($title)
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-heading font-semibold text-primary">{{ $title }}</h3>
                    <button @click="show = false" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif
            <div>
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
