@props([
    'title' => null,
    'description' => 'Transform your body, transform your life. Join MA-Fitness Gym for AI-powered training, smart nutrition, and expert guidance.',
    'canonical' => url()->current(),
    'ogImage' => null,
    'ogType' => 'website',
])

<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="description" content="{{ $description }}" />
<link rel="canonical" href="{{ $canonical }}" />

<meta property="og:title" content="{{ $title ? $title.' - '.config('app.name') : config('app.name') }}" />
<meta property="og:description" content="{{ $description }}" />
<meta property="og:type" content="{{ $ogType }}" />
<meta property="og:url" content="{{ $canonical }}" />
<meta property="og:site_name" content="{{ config('app.name') }}" />
@if ($ogImage)
    <meta property="og:image" content="{{ $ogImage }}" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
@endif

<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="{{ $title ? $title.' - '.config('app.name') : config('app.name') }}" />
<meta name="twitter:description" content="{{ $description }}" />
@if ($ogImage)
    <meta name="twitter:image" content="{{ $ogImage }}" />
@endif

<title>{{ $title ? $title.' - '.config('app.name') : config('app.name') }}</title>

<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">

@fonts
@vite(['resources/css/app.css', 'resources/js/app.js'])
