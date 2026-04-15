{{-- Map module disabled - no leaflet map --}}
@if(config('diangraha.map_show', false))
    {{-- Map is disabled, no leaflet map loaded --}}
@else
    <div class="alert alert-info mt-3">
        <i class="fas fa-info-circle"></i> Map functionality is currently disabled. Location selection is now handled through dropdown menus.
    </div>
@endif
