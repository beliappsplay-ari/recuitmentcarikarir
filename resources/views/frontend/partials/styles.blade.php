<link rel="icon" type="image/png" href="{{ asset($setting->favicon_image) }}">

{{-- Optimized CSS Loading Strategy --}}

<!-- Preconnect to external resources -->
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com">

<!-- Critical fonts with font-display: swap for better performance -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

@stack('frontend_links')
@yield('frontend_links')

{{-- Use optimized CSS bundle instead of heavy app.css --}}
@vite(['resources/frontend/sass/app.scss','resources/frontend/app-optimized.css'])

{{-- Load non-critical CSS asynchronously --}}
<link rel="preload" href="{{ asset('frontend/assets/css/free-guide.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="{{ asset('frontend/assets/css/free-guide.css') }}"></noscript>

@php
  $sessionPrimaryColor = session('primaryColor');
  $primaryColor = $sessionPrimaryColor ? $sessionPrimaryColor : $setting->frontend_primary_color;
@endphp

    <!-- PWA Meta Theme color and link Start  -->
    @if($setting->pwa_enable)
        <meta name="theme-color" content="{{ $primaryColor }}"/>
        <link rel="apple-touch-icon" href="{{ $setting->favicon_image_url }}">
        <link rel="manifest" href="{{ asset('/manifest.json') }}">
    @endif
    <!-- PWA Meta Theme color and link End -->

<!-- Inline critical CSS for better performance -->
<style>
    :root {
        --primary-500: {{ $primaryColor }} !important;
        --primary-600: {{ adjustBrightness($primaryColor, -0.2) }} !important;
        --primary-200: {{ adjustBrightness($primaryColor, 0.7) }} !important;
        --primary-100: {{ adjustBrightness($primaryColor, 0.8) }} !important;
        --primary-50: {{ adjustBrightness($primaryColor, 0.93) }} !important;
        --gray-20: {{  adjustBrightness($primaryColor, 0.98) }} !important;
    }
    
    /* Critical above-the-fold styles */
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        margin: 0;
        padding: 0;
        line-height: 1.5;
    }
    
    /* Prevent layout shift */
    .hero-section {
        min-height: 60vh;
    }
    
    /* Loading skeleton for better perceived performance */
    .loading-skeleton {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
    }
    
    @keyframes loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
</style>

{{-- Conditionally load heavy CSS only when needed --}}
@stack('heavy_css')
@yield('heavy_css')
