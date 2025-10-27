@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center w-full px-4 py-2 rounded-md text-jm-blue bg-jm-yellow font-bold transition-colors duration-200'
            : 'flex items-center w-full px-4 py-2 rounded-md text-gray-200 hover:bg-white/10 hover:text-white transition-colors duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>