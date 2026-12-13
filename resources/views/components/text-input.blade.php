@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'app-control w-full px-3.5 py-2.5 text-sm shadow-sm placeholder:text-slate-400 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:opacity-70']) }}>
