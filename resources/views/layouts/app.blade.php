@php
    $currentRoute = request()->route()->getName();
    $pageKey = match ($currentRoute) {
        'home' => 'home',
        'about' => 'about',
        'contact.index' => 'contact',
        'products.index' => 'products',
        'careers.index' => 'careers',
        default => null
    };

    $seoSettings = \App\Models\UnifiedSeo::getInstance();
    $seoData = $pageKey ? $seoSettings->getPageData($pageKey) : null;
@endphp

<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @if($seoData && $seoData['active'] && $seoData['meta_title'])
        <title>{{ $seoData['meta_title'] }}</title>
        @if($seoData['meta_description'])
            <meta name="description" content="{{ $seoData['meta_description'] }}">
        @endif
        @if($seoData['meta_keywords'])
            <meta name="keywords" content="{{ $seoData['meta_keywords'] }}">
        @endif
        @if($seoData['canonical'])
            <link rel="canonical" href="{{ $seoData['canonical'] }}">
        @endif
        @if(!$seoData['indexable'])
            <meta name="robots" content="noindex, nofollow">
        @else
            <meta name="robots" content="index, follow">
        @endif
    @else
        <title>@yield('title', $seoSettings->site_name ?? 'C-Project')</title>
        <meta name="description" content="@yield('description', 'أثاث منزلي فاخر وتصاميم عصرية')">
        <meta name="robots" content="index, follow">
    @endif

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    @if($seoData && $seoData['active'] && ($seoData['og_title'] || $seoData['meta_title']))
        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ request()->url() }}">
        <meta property="og:title" content="{{ $seoData['og_title'] ?: $seoData['meta_title'] ?: $seoData['title'] }}">
        @if($seoData['og_description'] || $seoData['meta_description'])
            <meta property="og:description" content="{{ $seoData['og_description'] ?: $seoData['meta_description'] }}">
        @endif
        @if($seoData['og_image'])
            <meta property="og:image" content="{{ Storage::url($seoData['og_image']) }}">
            <meta property="og:image:width" content="1200">
            <meta property="og:image:height" content="630">
            <meta property="og:image:alt" content="{{ $seoData['meta_title'] ?? $seoData['title'] }}">
        @elseif($seoSettings->default_og_image)
            <meta property="og:image" content="{{ Storage::url($seoSettings->default_og_image) }}">
            <meta property="og:image:width" content="1200">
            <meta property="og:image:height" content="630">
            <meta property="og:image:alt" content="{{ $seoSettings->site_name }}">
        @endif
        <meta property="og:site_name" content="{{ $seoSettings->site_name ?? config('app.name') }}">
        <meta property="og:locale" content="en_US">


    @endif

    <!-- Critical Resource Hints -->
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Optimized Font Loading -->
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap"
        media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap">
    </noscript>

    <!-- Sitemap -->
    <link rel="sitemap" type="application/xml" href="{{ url('/sitemap.xml') }}">


    <!-- Custom CSS and JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }
    </style>
</head>

<body class="font-sans antialiased" style="font-display: swap;">
    <!-- Navigation -->
    @hasSection('hide_chrome')
    @else
        @include('partials.navigation')
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Floating Cart Button (always available) -->
    <button id="cart-fab" aria-label="عرض السلة"
        class="fixed bottom-4 left-4 z-[80] h-12 px-4 rounded-full bg-amber-500 hover:bg-amber-600 text-white font-semibold shadow-lg flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m5-9v9m4-9v9m4-9l2 9" />
        </svg>
        <span>السلة</span>
        <span id="cart-fab-badge" class="mr-1 text-xs bg-white/20 px-2 py-0.5 rounded-full">0</span>
    </button>
    <x-cart.drawer />

    @hasSection('hide_chrome')
    @else
        @include('partials.footer')
    @endif

    @stack('scripts')

    @if(session('success') || session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const type = "{{ session('error') ? 'error' : 'success' }}";
                const message = "{{ session('error') ?? session('success') }}";

                // Ensure showToast is available
                if (typeof window.showToast === 'function') {
                    window.showToast(message, type);
                } else {
                    console.warn('Toast utility not loaded');
                }
            });
        </script>
    @endif
</body>

</html>