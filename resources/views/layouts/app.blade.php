<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Rovigo in Love | Corri con il cuore' }}</title>
    <meta name="description" content="{{ $description ?? 'Rovigo in Love: half marathon, staffetta e city run nel cuore di Rovigo.' }}">
    @isset($canonical)
        <link rel="canonical" href="{{ $canonical }}">
    @endisset
    <link rel="icon" type="image/svg+xml" href="/images/rovigo/logo-blue.svg">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? 'Rovigo in Love | Corri con il cuore' }}">
    <meta property="og:description" content="{{ $description ?? 'Rovigo in Love: half marathon, staffetta e city run nel cuore di Rovigo.' }}">
    <meta property="og:url" content="{{ $canonical ?? url()->current() }}">
    <meta property="og:image" content="{{ url('/images/rovigo/hero-2026.png') }}">
    <meta property="og:locale" content="it_IT">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? 'Rovigo in Love | Corri con il cuore' }}">
    <meta name="twitter:description" content="{{ $description ?? 'Rovigo in Love: half marathon, staffetta e city run nel cuore di Rovigo.' }}">
    <meta name="twitter:image" content="{{ url('/images/rovigo/hero-2026.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/style.css?v=62">
    <link rel="stylesheet" href="/iscritti-home.css?v=1.3">
    <link rel="stylesheet" href="/rovigo.css?v=1.0">
    @stack('head')
</head>

<body class="{{ $bodyClass ?? '' }}">
    <div class="site-header">        
        @include('partials.navbar')
    </div>

    @yield('content')

    @include('partials.footer')
    @include('partials.cookie-banner')

    @stack('scripts')
</body>
</html>
