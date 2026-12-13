<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-xl border border-transparent bg-[#bd554b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#a94740] focus:outline-none focus:ring-2 focus:ring-[#bd554b]/40 focus:ring-offset-2 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
