<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title inertia>{{ config('app.name', 'Laravel') }}</title>

    {{--
        @canonical favicon links. Only icons that exist and aren't empty get a link, each versioned by
        its mtime so a replaced icon beats the browser's favicon cache on a long-lived .test domain.
        With no icon at all, data:, stops the browser from requesting /favicon.ico and caching "no icon".
        Never ship a 0-byte favicon.ico: that is the cached blank this guards against.
    --}}
    @php
        $icons = collect([
            ['rel' => 'icon', 'file' => 'favicon.svg', 'type' => 'image/svg+xml'],
            ['rel' => 'icon', 'file' => 'favicon-32x32.png', 'type' => 'image/png', 'sizes' => '32x32'],
            ['rel' => 'icon', 'file' => 'favicon-16x16.png', 'type' => 'image/png', 'sizes' => '16x16'],
            ['rel' => 'icon', 'file' => 'favicon.ico', 'sizes' => 'any'],
            ['rel' => 'apple-touch-icon', 'file' => 'apple-touch-icon.png', 'sizes' => '180x180'],
        ])->filter(fn (array $icon) => @filesize(public_path($icon['file'])) > 0);
    @endphp
    @forelse ($icons as $icon)
        <link rel="{{ $icon['rel'] }}" href="{{ asset($icon['file']) }}?v={{ filemtime(public_path($icon['file'])) }}"
            @isset($icon['type']) type="{{ $icon['type'] }}" @endisset
            @isset($icon['sizes']) sizes="{{ $icon['sizes'] }}" @endisset>
    @empty
        <link rel="icon" href="data:,">
    @endforelse

    @fonts
    @routes
    @vite(['resources/js/app.ts', "resources/js/Pages/{$page['component']}.vue"])
    @inertiaHead
</head>

<body>
    @inertia
</body>

</html>
