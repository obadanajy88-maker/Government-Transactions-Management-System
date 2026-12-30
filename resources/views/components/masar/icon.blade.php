@props(['name', 'size' => 24])

@php
    $icons = [
        'brand' => 'M5 19v-7a4 4 0 0 1 4-4h10 M15 4l4 4-4 4 M10 19v-3a2 2 0 0 1 2-2h6',
        'passport' => 'M6 3h12a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z M16 11a4 4 0 1 0-8 0 4 4 0 0 0 8 0z M8 11h8 M12 7c2 2 2 6 0 8-2-2-2-6 0-8z M9 18h6',
        'car' => 'M5 11l2-5h10l2 5 M4 16v3h2v-3m12 0v3h2v-3 M4 16h16v-3a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2z M8 14h.01m8 0h.01',
        'person' => 'M16 7a4 4 0 1 0-8 0 4 4 0 0 0 8 0z M4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2',
        'clock' => 'M21 12a9 9 0 1 0-18 0 9 9 0 0 0 18 0z M12 7v5l3 2',
        'next' => 'M20 12H4 M10 6l-6 6 6 6',
        'back' => 'M4 12h16 M14 6l6 6-6 6',
        'inbox' => 'M4 5h16l2 9v5H2v-5z M2 14h6l2 2h4l2-2h6',
        'file' => 'M7 3h7l4 4v14H7z M14 3v5h4 M10 12h5m-5 4h5',
    ];
@endphp

<svg {{ $attributes }} aria-hidden="true" focusable="false" width="{{ $size }}" height="{{ $size }}"
     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
     stroke-linecap="round" stroke-linejoin="round">
    <path d="{{ $icons[$name] }}"/>
</svg>
