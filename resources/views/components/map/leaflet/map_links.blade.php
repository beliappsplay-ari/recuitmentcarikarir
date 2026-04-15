{{-- Map module disabled - no links required --}}
@if(config('diangraha.map_show', false))
    <link href="{{ asset('backend/css/leaflet.css') }}" rel="stylesheet"/>
@endif
