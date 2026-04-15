@props(['linkActive', 'route', 'icon', 'path' => null, 'plus_icon' => null])

<li class="nav-item {{ ($path && $plus_icon) ? 'hover-icon' : '' }}">
    <a href="{{ route($route) }}" class="nav-link {{ $linkActive ? 'active' : '' }}">
        <i class="nav-icon {{ $icon }}"></i>
        <p>{{ $slot }}</p>
    </a>
    @if($path && $plus_icon)
    <a href="{{ route($path) }}">
        <i class="{{ $plus_icon }} right ico" aria-hidden="true"></i>
    </a>
    @endif
</li>
