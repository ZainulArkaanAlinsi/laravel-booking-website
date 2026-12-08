{{-- Hand-drawn flat scenes for destinations: no stock photos. $motif: temple, tower, mountain, city, sea --}}
<svg class="scene" viewBox="0 0 200 150" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
    <circle class="scene__sun" cx="150" cy="42" r="19" fill="#ffd27a"/>
    @switch($motif)
        @case('temple')
            <path fill="#fff" opacity=".22" d="M0 118q50-30 100-8t100-14v54H0z"/>
            <g fill="#2b1a12" opacity=".82">
                <path d="M86 150V72l-6 3V66l-7 3V60l9-4V47l9-14v117z"/>
                <path d="M114 150V72l6 3V66l7 3V60l-9-4V47l-9-14v117z"/>
                <path d="M60 150v-26l8-8 8 8v26zM124 150v-26l8-8 8 8v26z"/>
            </g>
            @break
        @case('tower')
            <g fill="#fff" opacity=".24"><path d="M10 150V96h22v54zM38 150V80h18v70zM148 150V88h20v62zM172 150v-48h18v48z"/></g>
            <g fill="#1d1b2e" opacity=".85">
                <path d="M96 38h8l3 82h-14z"/><path d="M78 118h44l-6 12H84z"/><path d="M70 130h60v20H70z"/>
                <path d="M100 18c8 8 8 14 4 20h-8c-4-6-4-12 4-20z" fill="#ffb020"/>
            </g>
            @break
        @case('mountain')
            <path fill="#fff" opacity=".28" d="M-10 150 62 62l40 52 28-34 80 70z"/>
            <path fill="#12352b" opacity=".82" d="M-10 150 40 98l24 22 42-46 58 76z"/>
            <path fill="#fff" opacity=".85" d="m106 74 14 18-9-3-6 7-5-8-8 4z"/>
            <g fill="#0b221b"><path d="m150 150 12-34 12 34zM170 150l10-28 10 28zM16 150l10-28 10 28z"/></g>
            @break
        @case('city')
            <g fill="#fff" opacity=".25"><path d="M0 150v-52h24v52zM176 150v-66h24v66z"/></g>
            <g fill="#17223b" opacity=".85"><path d="M30 150V78h26v72zM62 150V52h30v98zM98 150V90h22v60zM126 150V66h28v84z"/></g>
            <g fill="#ffe2a3"><path d="M68 62h6v8h-6zM80 62h6v8h-6zM68 80h6v8h-6zM80 98h6v8h-6zM132 76h6v8h-6zM144 94h6v8h-6zM36 88h6v8h-6z"/></g>
            @break
        @default
            <path fill="#0e3a4a" opacity=".55" d="M0 112q25-12 50 0t50 0 50 0 50 0v38H0z"/>
            <g fill="#2b1a12" opacity=".85"><path d="M66 112h74l-12 16H80z"/><path d="M102 54v56H72z" fill="#fff"/><path d="M107 66v44h26z" fill="#ffe2a3"/></g>
            <path fill="#0e3a4a" opacity=".8" d="M0 130q25-12 50 0t50 0 50 0 50 0v20H0z"/>
    @endswitch
</svg>
