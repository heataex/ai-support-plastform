@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[var(--app-teal)] text-sm font-semibold leading-5 text-[var(--app-ink)] focus:outline-none focus:border-[var(--app-teal-dark)] transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-slate-500 hover:text-[var(--app-ink)] hover:border-[var(--app-line)] focus:outline-none focus:text-[var(--app-ink)] focus:border-[var(--app-line)] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
