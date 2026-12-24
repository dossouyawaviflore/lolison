<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#079b3a] border border-transparent rounded-xl font-semibold text-sm text-white hover:bg-[#057b2d] active:bg-[#046826] focus:outline-none focus:ring-2 focus:ring-[#079b3a] focus:ring-offset-2 transition ease-in-out duration-150 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
