{{-- Map module disabled - no edit leaflet map --}}
@if(config('diangraha.map_show', false))
    {{-- Map is disabled, no edit leaflet map loaded --}}
@else
    <div class="alert alert-info mt-3">
        <i class="fas fa-info-circle"></i> Map editing is currently disabled. Please use the location dropdown fields instead.
    </div>
@endif
