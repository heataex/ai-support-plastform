@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[var(--app-teal)] text-start text-base font-semibold text-[var(--app-teal-dark)] bg-[var(--app-teal-soft)] focus:outline-none focus:text-[var(--app-teal-dark)] focus:bg-[var(--app-teal-soft)] focus:border-[var(--app-teal-dark)] transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-slate-600 hover:text-[var(--app-ink)] hover:bg-[#f8f6f1] hover:border-[var(--app-line)] focus:outline-none focus:text-[var(--app-ink)] focus:bg-[#f8f6f1] focus:border-[var(--app-line)] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
