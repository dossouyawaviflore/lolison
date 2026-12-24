<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white border border-[#e1e7e2] rounded-xl font-semibold text-sm text-[#101310] shadow-sm hover:border-[#079b3a] hover:text-[#079b3a] focus:outline-none focus:ring-2 focus:ring-[#079b3a] focus:ring-offset-2 disabled:opacity-40 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
