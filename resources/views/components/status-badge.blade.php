@props(['status'])

@php
    $colors = [
        'done' => 'bg-success',
        'pending' => 'bg-danger',
        'in_progress' => 'bg-warning',
    ];
@endphp

<span class="badge text-capitalize rounded-pill bg-gradient {{ $colors[$status] ?? 'bg-secondary' }}">
    {{ str_replace('_', ' ', $status) }}
</span>
