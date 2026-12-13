@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-[var(--app-ink)]']) }}>
    {{ $value ?? $slot }}
</label>
