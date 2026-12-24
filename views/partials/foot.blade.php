{{-- The foot: the sections, the menu in the Footer place, the site's own line and the copyright. Small screens show the follow icons here too, because the side menu is folded away. --}}
@php
    $links = fn (string $slot): array => array_filter($navigation[$slot] ?? [], fn (array $item): bool => ($item['url'] ?? null) !== null);
    $note = trim((string) ($themeSettings['foot_note'] ?? ''));
    $owner = trim((string) ($themeSettings['publisher'] ?? '')) ?: $site->name;
@endphp
<footer class="foot">
    <div class="in">
        @foreach (['primary' => __('Sections, at the foot'), 'footer' => __('About this site')] as $slot => $label)
            @if ($links($slot) !== [])
                <nav aria-label="{{ $label }}">
                    <ul>
                        @foreach ($links($slot) as $item)
                            <li><a href="{{ $item['url'] }}"@if ($item['current']) aria-current="page"@endif @if ($item['opensNewTab']) target="_blank" rel="noopener"@endif>{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif
        @endforeach
        @include('theme::partials.follow')
        @if ($note !== '')
            <p>{{ $note }}</p>
        @endif
        <p>© {{ $site->year }} {{ $owner }}</p>
    </div>
</footer>
