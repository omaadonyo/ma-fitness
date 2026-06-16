<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <x-seo-meta :title="$title ?? null" />
    <x-schema-org />
    @fluxAppearance
</head>
<body class="bg-neutral-950 text-neutral-100 antialiased">
    @include('layouts.marketing.header')

    <main class="min-h-screen">
        {{ $slot }}
    </main>

    @include('layouts.marketing.footer')

    @fluxScripts
</body>
</html>
