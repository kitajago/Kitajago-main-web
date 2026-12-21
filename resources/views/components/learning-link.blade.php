@props(['url', 'label', 'linkText' => 'Buka tautan'])

@php
    $parts = parse_url($url);
    $host = strtolower($parts['host'] ?? '');
    $path = trim($parts['path'] ?? '', '/');
    $videoId = null;

    if ($host === 'youtu.be') {
        $videoId = $path;
    } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'www.youtube-nocookie.com'], true)) {
        if ($path === 'watch') {
            parse_str($parts['query'] ?? '', $query);
            $videoId = $query['v'] ?? null;
        } elseif (preg_match('~^(?:embed|shorts|live)/([^/]+)$~', $path, $matches)) {
            $videoId = $matches[1];
        }
    }
@endphp

@if (is_string($videoId) && preg_match('/\A[A-Za-z0-9_-]{11}\z/', $videoId))
    <details class="w-full space-y-3" x-data="{ opened: false }" x-on:toggle="if ($el.open) opened = true">
        <summary class="cursor-pointer font-semibold text-jk-blue">{{ $linkText }}</summary>
        <template x-if="opened">
            <iframe class="aspect-video w-full rounded-xl border border-jk-line"
                src="https://www.youtube-nocookie.com/embed/{{ $videoId }}"
                title="{{ $label }}" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </template>
        <a class="text-sm font-semibold text-jk-blue hover:underline" href="https://www.youtube.com/watch?v={{ $videoId }}" target="_blank" rel="noopener">Buka di YouTube</a>
    </details>
@elseif (in_array(strtolower($parts['scheme'] ?? ''), ['https', 'http'], true))
    <a class="font-semibold text-jk-blue hover:underline" href="{{ $url }}" target="_blank" rel="noopener">{{ $linkText }}</a>
@endif
