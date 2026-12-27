{{--
    The side menu: the site's name, the search, its sections, the languages this page can be read in and the follow
    icons. There is one copy. From 961px it is always in view; under that it is a popover the phone bar opens, which
    the browser opens, closes on Escape or a tap outside, and gives the focus back from, with no script. A browser too old for popovers has the script do the same.
--}}
@php
    $path = fn (?string $url): string => rtrim((string) parse_url((string) $url, PHP_URL_PATH), '/');
    // An article's section is marked too, found from its breadcrumb trail, without the home page.
    $trail = array_filter(array_map(fn ($crumb): string => $path($crumb->url), array_slice($page->breadcrumbs ?? [], 1)));
    $here = function (array $item) use (&$here, $path, $trail): bool {
        return ($item['current'] ?? false)
            || (($item['url'] ?? null) !== null && in_array($path($item['url']), $trail, true))
            || array_filter($item['children'] ?? [], $here) !== [];
    };
    $sections = $navigation['primary'] ?? [];
@endphp
<aside class="menu" id="menu" popover aria-label="{{ __('Site') }}">
    <div class="menu-head">
        @include('theme::partials.brand')
        <button class="menu-close" type="button" popovertarget="menu" popovertargetaction="hide"><svg class="line" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg><span class="sr-only">{{ __('Close menu') }}</span></button>
    </div>
    <div class="find"><x-teme::search-overlay id="menu-search" /><svg class="line" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4.5 4.5"/></svg></div>
    @if ($sections !== [])
        <nav aria-label="{{ __('Sections') }}">
            <ul class="places">
                @foreach ($sections as $item)
                    @php($open = $here($item))
                    <li>
                        @if (($item['url'] ?? null) !== null)
                            <a href="{{ $item['url'] }}"@if ($open) class="here"@endif @if ($item['current']) aria-current="page"@endif @if ($item['opensNewTab']) target="_blank" rel="noopener"@endif>{{ $item['label'] }}</a>
                        @else
                            <span>{{ $item['label'] }}</span>
                        @endif
                        @if (($item['children'] ?? []) !== [] && ($open || ($item['url'] ?? null) === null))
                            <ul>
                                @foreach ($item['children'] as $child)
                                    @if (($child['url'] ?? null) !== null)
                                        <li><a href="{{ $child['url'] }}"@if ($here($child)) class="here"@endif @if ($child['current']) aria-current="page"@endif @if ($child['opensNewTab']) target="_blank" rel="noopener"@endif>{{ $child['label'] }}</a></li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>
    @endif
    <div class="menu-foot">
        @if (count($alternates ?? []) > 1)
            <nav aria-labelledby="tongues">
                <p id="tongues">{{ __('Languages') }}</p>
                <ul class="tongues">
                    @foreach ($alternates as $version)
                        <li><a href="{{ $version->url }}" lang="{{ $version->tag }}" hreflang="{{ $version->tag }}"@if ($version->current) aria-current="true"@endif>{{ $version->name }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endif
        @include('theme::partials.follow')
    </div>
</aside>
