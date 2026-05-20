@props(['class' => 'h-10 w-auto'])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <path d="M8 36V12L24 4l16 8v24L24 44 8 36Z" stroke="currentColor" stroke-width="1.25" stroke-linejoin="round"/>
    <path d="M24 4v40M8 12l16 8 16-8M8 36l16-8 16 8" stroke="currentColor" stroke-width="1.25" stroke-linecap="round"/>
    <path d="M18 22h12l-6 10-6-10Z" fill="currentColor" fill-opacity="0.35"/>
</svg>
