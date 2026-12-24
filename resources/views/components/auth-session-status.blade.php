@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-semibold text-sm text-[#057b2d] bg-[#e8f6eb] border border-[#cfe8d6] rounded-xl px-4 py-3']) }}>
        {{ $status }}
    </div>
@endif
