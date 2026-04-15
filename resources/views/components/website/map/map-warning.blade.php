{{-- Map functionality has been disabled. Dropdown location system is now being used. --}}
@if(config('diangraha.map_show', false))
    <div class="alert alert-danger d-none mt-0" role="alert" id="map_wrong_key_warning"></div>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i>
        Map functionality is enabled. Please select your location on the map below.
    </div>
@else
    <div class="alert alert-success">
        <i class="fas fa-map-marker-alt"></i>
        Please select your location using the dropdown menus below.
    </div>
@endif
