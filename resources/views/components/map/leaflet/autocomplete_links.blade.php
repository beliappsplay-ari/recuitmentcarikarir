{{-- Map module disabled - no autocomplete links required --}}
@if(config('diangraha.map_show', false))
    <link rel="stylesheet" href="{{ asset('frontend/plugins/leaflet/autocomplete.min.css') }}">
@endif
