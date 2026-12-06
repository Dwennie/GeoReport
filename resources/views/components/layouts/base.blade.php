@props([
    'title' => null,
])

@php
    $appName = config('app.name', 'GeoReport');
    $fullTitle = $title ? "{$title} - {$appName}" : $appName;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') === 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <script>
            (function () {
                const cookieMatch = document.cookie.match(/(?:^|;\s*)appearance=([^;]+)/);
                const appearance = cookieMatch ? cookieMatch[1] : (localStorage.getItem('appearance') || '{{ $appearance ?? "system" }}');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (appearance === 'dark' || (appearance === 'system' && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
            })();
        </script>

        <style>
            html {
                background-color: #f4f6f9;
            }
            html.dark {
                background-color: #0b131e;
            }
        </style>

        <title>{{ $fullTitle }}</title>

        <link rel="icon" href="/images/loon-seal.png" type="image/png">
        <link rel="apple-touch-icon" href="/images/loon-seal.png">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-background font-sans text-foreground antialiased">
        {{ $slot }}
    </body>
</html>
