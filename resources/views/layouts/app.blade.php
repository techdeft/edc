<!DOCTYPE html>
<html class="scroll-smooth" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Buffalo Narrows EDC')</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Serif:wght@400;600;700;900&amp;family=Manrope:wght@400;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-tint": "#764b9c",
                        "surface-container-lowest": "#ffffff",
                        "tertiary-fixed": "#f1dbff",
                        "primary-fixed": "#f1daff",
                        "outline": "#7d7481",
                        "surface-container-highest": "#e1e3e4",
                        "secondary-container": "#fed65b",
                        "primary": "#21003c",
                        "surface-container-low": "#f3f4f5",
                        "on-secondary-fixed-variant": "#574500",
                        "surface-dim": "#d9dadb",
                        "on-primary": "#ffffff",
                        "inverse-on-surface": "#f0f1f2",
                        "surface-container-high": "#e7e8e9",
                        "secondary": "#735c00",
                        "primary-fixed-dim": "#dfb7ff",
                        "surface-container": "#edeeef",
                        "background": "#f8f9fa",
                        "error": "#ba1a1a",
                        "tertiary-container": "#3d006b",
                        "on-secondary-fixed": "#241a00",
                        "secondary-fixed-dim": "#e9c349",
                        "tertiary": "#20003c",
                        "on-secondary-container": "#745c00",
                        "secondary-fixed": "#ffe088",
                        "on-tertiary-fixed": "#2d0050",
                        "error-container": "#ffdad6",
                        "on-primary-fixed-variant": "#5d3282",
                        "tertiary-fixed-dim": "#deb7ff",
                        "on-error": "#ffffff",
                        "on-tertiary-fixed-variant": "#680eac",
                        "surface-variant": "#e1e3e4",
                        "on-tertiary": "#ffffff",
                        "on-primary-fixed": "#2d004f",
                        "on-secondary": "#ffffff",
                        "on-error-container": "#93000a",
                        "surface": "#f8f9fa",
                        "on-primary-container": "#a97bd0",
                        "inverse-surface": "#2e3132",
                        "inverse-primary": "#dfb7ff",
                        "outline-variant": "#cec3d1",
                        "on-surface-variant": "#4b4450",
                        "surface-bright": "#f8f9fa",
                        "on-background": "#191c1d",
                        "on-surface": "#191c1d",
                        "primary-container": "#3b0d60",
                        "on-tertiary-container": "#b56afb"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "container-max": "1280px",
                        "stack-sm": "1rem",
                        "unit": "8px",
                        "gutter": "24px",
                        "stack-lg": "4rem",
                        "margin": "32px",
                        "stack-md": "2rem"
                    },
                    "fontFamily": {
                        "headline-lg": ["Noto Serif"],
                        "body-md": ["Manrope"],
                        "body-lg": ["Manrope"],
                        "headline-xl": ["Noto Serif"],
                        "headline-md": ["Noto Serif"],
                        "label-sm": ["Manrope"]
                    },
                    "fontSize": {
                        "headline-lg": ["32px", { "lineHeight": "40px", "fontWeight": "600" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "headline-xl": ["48px", { "lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                        "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600" }]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .tonal-layering-with-stack-lg-padding {
            padding-top: 4rem;
            padding-bottom: 4rem;
        }
    </style>
    @stack('styles')
</head>

<body class="bg-background text-on-surface font-body-md">
    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>

</html>
