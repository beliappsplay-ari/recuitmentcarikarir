{{-- Map module disabled - no edit google map --}}
@if(config('diangraha.map_show', false))
    {{-- Map is disabled, no edit google map loaded --}}
@else
    <div class="alert alert-info mt-3">
        <i class="fas fa-info-circle"></i> Google Map editing is currently disabled. Please use the location dropdown fields instead.
    </div>
@endif
