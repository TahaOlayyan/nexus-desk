<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none" class="{{ $class ?? 'w-9 h-9' }} shrink-0" aria-hidden="true">
    @php $nxUid = 'nx' . substr(md5(uniqid('', true)), 0, 8); @endphp
    <defs>
        <linearGradient id="{{ $nxUid }}-bg" x1="4" y1="4" x2="60" y2="60" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#102A33"/>
            <stop offset="100%" stop-color="#0E4F56"/>
        </linearGradient>
        <linearGradient id="{{ $nxUid }}-sheen" x1="32" y1="2" x2="32" y2="34" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#F8FAFC" stop-opacity="0.18"/>
            <stop offset="100%" stop-color="#F8FAFC" stop-opacity="0"/>
        </linearGradient>
        <clipPath id="{{ $nxUid }}-clip"><rect x="32" y="19" width="23" height="26"/></clipPath>
    </defs>
    <rect x="2" y="2" width="60" height="60" rx="16" fill="url(#{{ $nxUid }}-bg)"/>
    <path d="M18 3.5H46C53.732 3.5 60 9.768 60 17.5V27C48 31.5 16 31.5 4 27V17.5C4 9.768 10.268 3.5 18 3.5Z" fill="url(#{{ $nxUid }}-sheen)"/>
    <rect x="2.75" y="2.75" width="58.5" height="58.5" rx="15.25" stroke="#E2E8F0" stroke-opacity="0.22" stroke-width="1.5"/>
    <path d="M11 45V19H16.4L25 34.8V19H30V45H24.6L16 29.2V45H11Z" fill="#F8FAFC"/>
    <g clip-path="url(#{{ $nxUid }}-clip)" stroke-width="5.6">
        <path d="M54.2 16.5L46.09 28.26" stroke="#5EEAD4"/>
        <path d="M40.91 35.74L32.8 47.5" stroke="#5EEAD4"/>
        <path d="M32.8 16.5L54.2 47.5" stroke="#F8FAFC"/>
    </g>
</svg>
