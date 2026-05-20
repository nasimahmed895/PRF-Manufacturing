@props([
    'title' => null,
    'metaDescription' => null,
    'transparentNav' => false,
])

<!DOCTYPE html>
<html class="scroll-smooth" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description"
        content="{{ $metaDescription ?? 'PRF Fashion — a garment manufacturing and wholesale apparel company based in Bangladesh, specializing in shirts, polos, t-shirts, and bulk production for global and local brands.' }}">

    <meta name="theme-color" content="#2F2FE4">

    <title>{{ $title ? $title . ' | ' : '' }}PRF Fashion</title>

    <link rel="preconnect" href="https://fonts.bunny.net">

    <link
        href="https://fonts.bunny.net/css?family=cormorant-garamond:400,500,600,700|dm-sans:400,500,600,700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-primary text-mint">

    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[100] focus:rounded-md focus:bg-emerald focus:px-4 focus:py-2 focus:text-primary">
        Skip to content
    </a>

    <x-navbar :transparent="$transparentNav" />

    <main id="main-content">
        {{ $slot }}
    </main>

    <x-footer />

</body>

</html>
