@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-amber-400 text-start text-base font-semibold text-forest-700 bg-forest-50 focus:outline-none focus:text-forest-800 focus:bg-forest-100 focus:border-forest-700 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-ink-soft hover:text-ink hover:bg-paper-dim hover:border-[#D9DAD0] focus:outline-none focus:text-ink focus:bg-paper-dim focus:border-[#D9DAD0] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
