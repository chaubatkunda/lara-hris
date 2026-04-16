@props(['route', 'icon', 'label'])

@php
    $active = request()->routeIs($route . '*');
@endphp

<li @class([
    'sidebar-item',
    'active' => $active
])>
    <a href="{{ route($route) }}" class="sidebar-link">
        <i class="{{ $icon }}"></i>
        <span>{{ $label }}</span>
    </a>
</li>
