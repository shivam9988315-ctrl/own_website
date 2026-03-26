@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-indigo-400 bg-indigo-500/15 py-2 ps-3 pe-4 text-start text-base font-medium text-indigo-200 transition duration-150 ease-in-out focus:outline-none'
            : 'block w-full border-l-4 border-transparent py-2 ps-3 pe-4 text-start text-base font-medium text-slate-300 transition duration-150 ease-in-out hover:border-white/20 hover:bg-white/5 hover:text-white focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
