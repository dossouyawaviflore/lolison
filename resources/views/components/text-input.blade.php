@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full rounded-xl border-[#e1e7e2] bg-white text-sm text-[#101310] placeholder:text-gray-400 shadow-sm focus:border-[#079b3a] focus:ring-[#079b3a]']) }}>
