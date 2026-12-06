@php
    $type = $type ?? 'default';
    $size = $size ?? '2rem';
    $color = $color ?? 'currentColor';
    $weight = $weight ?? 'medium';
@endphp

{{-- Humanized SVG icons -- Warm, organic, approachable --}}
@switch($type)
    @case('academic')
        <svg class="human-icon human-icon-academic" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="{{ $color }}" stroke-width="{{ $weight === 'bold' ? 3 : 2 }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M24 12c0 1.05-0.2 2.08-0.59 3.04-1.18 2.92-4.06 4.92-7 4.92s-5.82-2-7-4.92C0.2 14.08 0 13.05 0 12s0.2-2.08 0.59-3.04C4.06 3.08 6.94 1.08 10 1.08s5.94 2 7 4.92c0.39 0.96 0.59 1.99 0.59 3.04ZM10 18H7v-2h3ZM15 18h-3v-2h3Z" />
            <path d="M10 14V6m0 0h4m-4 0v8M3 18h18" />
        </svg>
    @break

    @case('exams')
        <svg class="human-icon human-icon-exams" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="{{ $color }}" stroke-width="{{ $weight === 'bold' ? 3 : 2 }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="2" y="3" width="20" height="14" rx="2" ry="2" />
            <line x1="8" y1="21" x2="16" y2="21" />
            <line x1="12" y1="17" x2="12" y2="21" />
        </svg>
    @break

    @case('finance')
        <svg class="human-icon human-icon-finance" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="{{ $color }}" stroke-width="{{ $weight === 'bold' ? 3 : 2 }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="1" y="4" width="22" height="16" rx="2" ry="2" />
            <line x1="1" y1="10" x2="23" y2="10" />
            <line x1="6" y1="16" x2="18" y2="16" />
            <circle cx="12" cy="10" r="2" />
        </svg>
    @break

    @case('calendar')
        <svg class="human-icon human-icon-calendar" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="{{ $color }}" stroke-width="{{ $weight === 'bold' ? 3 : 2 }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
            <line x1="16" y1="2" x2="16" y2="6" />
            <line x1="8" y1="2" x2="8" y2="6" />
            <line x1="3" y1="10" x2="21" y2="10" />
        </svg>
    @break

    @case('library')
        <svg class="human-icon human-icon-library" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="{{ $color }}" stroke-width="{{ $weight === 'bold' ? 3 : 2 }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
        </svg>
    @break

    @case('default')
        <svg class="human-icon human-icon-shield" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="{{ $color }}" stroke-width="{{ $weight === 'bold' ? 3 : 2 }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
        </svg>
    @break
@endswitch
