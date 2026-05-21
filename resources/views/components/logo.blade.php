@props(['class' => 'h-auto w-auto'])

<img src="{{ asset('/logo.jpg') }}" alt="Logo" {{ $attributes->merge(['class' => $class]) }}>
