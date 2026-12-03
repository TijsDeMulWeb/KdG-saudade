<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true" {{ $attributes }}>
    <circle cx="50" cy="50" r="12" />
    @foreach([0, 90, 180, 270] as $angle)
        <g transform="rotate({{ $angle }} 50 50)">
            <circle cx="24" cy="24" r="8" />
            <path d="M19 43C34 43 43 34 43 19" fill="none" stroke="currentColor" stroke-width="8" stroke-linecap="round" />
        </g>
    @endforeach
</svg>
