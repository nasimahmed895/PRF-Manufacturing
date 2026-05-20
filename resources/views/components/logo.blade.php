@props(['class' => 'h-10 w-auto'])

<img src="{{ asset('/logo.jpeg') }}" alt="Logo" {{ $attributes->merge(['class' => $class]) }}>
