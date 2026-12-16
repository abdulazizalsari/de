@props(['name'])
@php
    $paths = [
        'ledger' => 'M3 3h18v18H3zM3 9h18M9 9v12m4-8h4m-4 4h4',
        'chat' => 'M4 3h16q2 0 2 2v11q0 2-2 2H9l-6 4V5q0-2 1-2ZM8 9h9M8 13h5',
        'quote' => 'M3 3h18v18H3zM7 15l4-4 3 2 4-6m-4 0h4v4',
        'house' => 'M3 10 12 3l9 7v10a1 1 0 0 1-1 1h-5v-8H9v8H4a1 1 0 0 1-1-1Z',
        'briefcase' => 'M4 7h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2ZM8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M2 12q10 4 20 0M12 13v3',
        'grid' => 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
        'users' => 'M15 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M12.5 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0ZM16 3.3a4 4 0 0 1 0 7.4M22 21v-2a4 4 0 0 0-4-4',
        'mail' => 'M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2ZM2 7l10 7 10-7',
        'languages' => 'M2 5h12M8 2v3M12 5Q10 14 3 17M5 9q2 4 6 6M12 22l5-13 5 13M14 18h6',
        'sun' => 'M16 12a4 4 0 1 1-8 0 4 4 0 1 1 8 0ZM12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5',
        'moon' => 'M21 13a9 9 0 1 1-10-10 8 8 0 0 0 10 10Z',
        'menu' => 'M3 5h18M3 12h18M3 19h18',
        'close' => 'M5 5l14 14M19 5 5 19',
        'arrow' => 'M3 12h18m-7-7 7 7-7 7',
        'up' => 'M12 21V3m-7 7 7-7 7 7',
        'phone' => 'M22 17v3a2 2 0 0 1-2 2C10 21 3 14 2 4a2 2 0 0 1 2-2h3l2 6-2 2q2 5 7 7l2-2Z',
        'location' => 'M20 10q0 5-8 12-8-7-8-12a8 8 0 1 1 16 0ZM15 10a3 3 0 1 1-6 0 3 3 0 1 1 6 0Z',
        'whatsapp' => 'M4 17a10 10 0 1 1 4 4l-6 1zM8 7h2l1 3-1 1q1 2 3 3l1-1 3 1v2q-1 2-5 0t-5-7z',
        'instagram' => 'M8 2h8a6 6 0 0 1 6 6v8a6 6 0 0 1-6 6H8a6 6 0 0 1-6-6V8a6 6 0 0 1 6-6ZM16 12a4 4 0 1 1-8 0 4 4 0 1 1 8 0ZM17.5 6.5h.1',
        'facebook' => 'M18 2h-3a6 6 0 0 0-6 6v3H6v4h3v7h5v-7h3l1-4h-4V8q0-2 2-2h2z',
        'linkedin' => 'M3 9h4v12H3zM7 4a2 2 0 1 1-4 0 2 2 0 1 1 4 0ZM11 9h3v2q6-5 7 2v8h-4v-7q-1-3-3 0v7h-3z',
        'youtube' => 'M4 5q8-1 16 0 3 7 0 14-8 1-16 0-3-7 0-14ZM10 9l5 3-5 3z',
        'privacy' => 'M12 2 3 6q0 12 9 16 9-4 9-16ZM8 12l3 3 5-6',
        'terms' => 'M4 2h10l6 6v14H4ZM14 2v6h6M8 12h8M8 16h6',
    ];
@endphp
<svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" {{ $attributes->class(['shrink-0', 'de-arrow' => $name === 'arrow']) }}>
    <path d="{{ $paths[$name] }}"/>
</svg>
