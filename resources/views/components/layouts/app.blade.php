<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'PROMOTECH India' }}</title>
    @isset($description)
        <meta name="description" content="{{ $description }}">
    @endisset
    <link rel="canonical" href="{{ $canonical ?? url()->current() }}">
    <meta property="og:site_name" content="PROMOTECH India">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? 'PROMOTECH India' }}">
    <meta property="og:url" content="{{ $canonical ?? url()->current() }}">
    @isset($description)
        <meta property="og:description" content="{{ $description }}">
    @endisset
    @vite(['resources/css/site.css', 'resources/js/site.js'])
</head>
<body>
    <a class="skip-link" href="#main">Skip to main content</a>
    <x-site-header />
    <main id="main">
        {{ $slot }}
    </main>
    <x-site-footer />
    <x-quick-contact />
</body>
</html>
