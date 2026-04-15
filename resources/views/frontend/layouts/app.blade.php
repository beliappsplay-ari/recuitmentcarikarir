<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('description')">
    <meta property="og:image" content="@yield('og:image')">
    <title>@yield('title') - {{ config('app.name') }}</title>

    @yield('ld-data')

    {{-- Core styles --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @include('frontend.partials.analytics')
    @include('frontend.partials.styles')
    @include('frontend.partials.preloader')
    @yield('css')

    {{-- Custom css and js --}}
    {!! $setting->header_css !!}
    {!! $setting->header_script !!}
</head>

<body dir="{{ langDirection() }}">
    {{-- Hidden inputs for JS --}}
    <input type="hidden" value="{{ current_country_code() }}" id="current_country_code">
    <input type="hidden" id="auth_user" value="{{ auth()->check() ? 1:0 }}">
    <input type="hidden" id="auth_user_id" value="{{ auth()->check() ? auth()->id():0 }}">

    {{-- App mode alert --}}
    <x-admin.app-mode-alert />

    {{-- Header --}}
    @include('frontend.partials.header')

    {{-- Main content --}}
    @yield('main')

    {{-- Footer --}}
    @if (!Route::is('candidate.*') && !Route::is('company.*'))
        @include('frontend.partials.footer')
    @endif

    {{-- Theme Switcher --}}
    @themeSwitcherWidget()

    {{-- Core Scripts --}}
    <script src="{{ asset('js/app.js') }}" defer></script>
    @include('frontend.partials.scripts')

    {{-- Custom JavaScript --}}
    {!! $setting->body_script !!}

    {{-- Cookies allowance --}}
    <x-frontend.cookies-allowance :cookies="$cookies" />

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Hide preloader
            const preloader = document.querySelector('.preloader');
            if (preloader) {
                preloader.style.display = 'none';
            }

            // Initialize popup functionality
            initializePopup();
        });

        function initializePopup() {
            if (shouldShowPopup()) {
                setTimeout(showPopup, 30000);
            }

            const closeButton = document.getElementById("close-popup");
            if (closeButton) {
                closeButton.addEventListener("click", closePopup);
            }

            const formButton = document.querySelector(".form-btn");
            if (formButton) {
                formButton.addEventListener("click", setFormSubmittedFlag);
            }
        }

        function showPopup() {
            const popup = document.getElementById("popup");
            if (popup) {
                popup.classList.add("active");
                document.body.style.overflow = "hidden";
            }
        }

        function closePopup() {
            const popup = document.getElementById("popup");
            if (popup) {
                popup.classList.remove("active");
                document.body.style.overflow = "auto";
                setPopupClosedFlag();
            }
        }

        function shouldShowPopup() {
            const now = Date.now();
            const lastClosed = localStorage.getItem("popupLastClosed");
            const formSubmitted = localStorage.getItem("formSubmitted");

            return !formSubmitted && (!lastClosed || now - lastClosed > 3600000);
        }

        function setPopupClosedFlag() {
            localStorage.setItem("popupLastClosed", Date.now());
        }

        function setFormSubmittedFlag() {
            localStorage.setItem("formSubmitted", "true");
        }
    </script>

    {{-- Additional scripts --}}
    @stack('scripts')
</body>
</html>