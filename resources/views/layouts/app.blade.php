<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $title = trim($__env->yieldContent('title')) ?: 'HibraOS: Next-Generation Firewall';
        $description = trim($__env->yieldContent('description')) ?: 'HibraOS is a next-generation firewall that protects, filters and connects your network: firewall and NAT, intrusion prevention, web and DNS filtering, VPN and multi-WAN, managed from one console.';
        $canonical = 'https://www.hibra.org'.(request()->path() === '/' ? '/' : '/'.request()->path());
        $image = 'https://www.hibra.org/images/og-hibraos.jpg';
    @endphp
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <link rel="canonical" href="{{ $canonical }}">
    <meta name="theme-color" content="#0b2259">
    <meta name="application-name" content="HibraOS">
    <meta name="author" content="KF Legacy Resources">
    <meta name="publisher" content="Ansar Technologies Sdn. Bhd.">

    {{-- How the page looks when shared on WhatsApp, Facebook, LinkedIn, Telegram and others --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="HibraOS">
    <meta property="og:locale" content="en_GB">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ $image }}">
    <meta property="og:image:secure_url" content="{{ $image }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="HibraOS: Every connection inspected. Every threat stopped.">

    {{-- and on X --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $image }}">
    <meta name="twitter:image:alt" content="HibraOS: Every connection inspected. Every threat stopped.">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    {{-- Who is behind the site, for search engines --}}
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            ['@type' => 'Organization', '@id' => 'https://www.hibra.org/#manufacturer', 'name' => config('site.manufacturer.name'),
             'url' => 'https://www.hibra.org/', 'logo' => 'https://www.hibra.org/icon-512.png', 'email' => config('site.manufacturer.email'),
             'telephone' => '+60 3-8959 0530',
             'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'B2-1-34, Tingkat 1, Jalan Pinggiran 1/3, Taman Pinggiran Putra',
                 'postalCode' => '43300', 'addressLocality' => 'Seri Kembangan', 'addressRegion' => 'Selangor', 'addressCountry' => 'MY']],
            ['@type' => 'WebSite', '@id' => 'https://www.hibra.org/#website', 'url' => 'https://www.hibra.org/', 'name' => 'HibraOS',
             'publisher' => ['@id' => 'https://www.hibra.org/#manufacturer']],
            ['@type' => 'SoftwareApplication', 'name' => 'HibraOS', 'applicationCategory' => 'SecurityApplication',
             'operatingSystem' => 'HibraOS (Debian based)', 'description' => $description, 'url' => 'https://www.hibra.org/',
             'publisher' => ['@id' => 'https://www.hibra.org/#manufacturer'], 'creator' => ['@type' => 'Organization', 'name' => config('site.developer.name')]],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
</head>
<body>
    @include('partials.mark')
    @include('partials.header')
    <main>
        @yield('content')
    </main>
    @include('partials.footer')
    <script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}"></script>
</body>
</html>
