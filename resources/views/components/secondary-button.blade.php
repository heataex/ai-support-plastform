<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center rounded-xl border border-[var(--app-line)] bg-[var(--app-paper)] px-4 py-2.5 text-sm font-semibold text-[var(--app-ink)] shadow-sm transition hover:bg-[#f8f6f1] focus:outline-none focus:ring-2 focus:ring-[var(--app-teal)] focus:ring-offset-2 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
