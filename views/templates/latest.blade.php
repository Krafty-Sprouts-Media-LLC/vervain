{{--
    The front page: the lead, up to three of the newest, the sections, then a way to the older stories.
    The sections are the site's own Featured posts cards when it has placed some in the Front page sections region.
    Until then the newest stories are grouped by the section each is filed under, so the page is whole with nothing set up.
    Every story is shown once. Later pages are a plain list.
--}}
@extends('theme::layouts.base')

@section('main')
    @php
        $feed = $page->feed->items;
        $rest = [...$page->featured, ...$feed];
        $chosen = false;
        // What the page shows above its sections, for the Featured posts cards, which leave those stories out. Noted before
        // the region is asked about, because asking draws it. It goes with the request.
        if ($page->lead !== null) {
            request()->attributes->set('vervain.shown', array_map(fn ($item): string => $item->url, [$page->lead, ...array_slice($rest, 0, 3)]));
        }
    @endphp
    @regionHasContent('front-sections')
        @php
            $chosen = true;
        @endphp
    @endregionHasContent
    <div class="in">
        @if ($page->lead === null)
            <header class="story-head">
                <h{{ $isFront ? 2 : 1 }}>{{ $page->feed->subject?->title ?? __('Latest stories') }}</h{{ $isFront ? 2 : 1 }}>
            </header>
            @if ($feed === [])
                <p>{{ __('Nothing published yet.') }}</p>
            @endif
            <div class="three">
                @foreach ($feed as $item)
                    @include('theme::partials.card', ['item' => $item])
                    <x-teme::between-items :after="$loop->iteration" :last="$loop->last" />
                @endforeach
            </div>
            @include('theme::partials.pages', ['pagination' => $page->feed->pagination])
        @else
            @php
                $of = fn ($item): string => (string) $item->kicker?->url;
                $filed = array_count_values(array_map($of, $rest));
                // Grouped by themselves, a section's only story waits for its section, so every section shows.
                $waits = fn ($item): bool => ! $chosen && count($rest) > 3 && $of($item) !== '' && $filed[$of($item)] === 1;
                $newest = array_values(array_filter(array_slice($rest, 0, 3), fn ($item): bool => ! $waits($item)));
                $newest = count($newest) > 1 ? $newest : array_slice($rest, 0, 3);
                $left = array_values(array_filter($rest, fn ($item): bool => ! in_array($item, $newest, true)));
                $groups = [];
                foreach ($chosen ? [] : $left as $item) {
                    $groups[$of($item)][] = $item;
                }
                $plain = $chosen ? $left : ($groups[''] ?? []);
                unset($groups['']);
                // Sections come in the order of the side menu, those with one story after the fuller ones. The largest place
                // in a section goes to a story with a picture.
                $path = fn (?string $url): string => rtrim((string) parse_url((string) $url, PHP_URL_PATH), '/');
                $under = function (array $item) use (&$under, $path): array {
                    return [$path($item['url'] ?? null), ...array_merge(...array_map($under, $item['children'] ?? []))];
                };
                $order = array_map($under, array_values($navigation['primary'] ?? []));
                $place = function (string $url) use ($order, $path): int {
                    foreach ($order as $i => $paths) {
                        if (in_array($path($url), $paths, true)) {
                            return $i;
                        }
                    }

                    return count($order);
                };
                foreach ($groups as &$group) {
                    usort($group, fn ($a, $b): int => ($a->image === null) <=> ($b->image === null));
                }
                unset($group);
                uksort($groups, fn (string $a, string $b): int => [count($groups[$a]) === 1, $place($a)] <=> [count($groups[$b]) === 1, $place($b)]);
                // A chosen section may have shown some of what is left.
                $shown = $chosen ? (array) request()->attributes->get('vervain.shown', []) : [];
                $plain = array_values(array_filter($plain, fn ($item): bool => ! in_array($item->url, $shown, true)));
            @endphp
            @if (! $isFront)
                <h1 class="sr-only">{{ $page->feed->subject?->title ?? __('Latest stories') }}</h1>
            @endif
            @include('theme::partials.tale', ['item' => $page->lead, 'as' => 'lead', 'words' => true, 'level' => 2, 'priority' => true])
            @if ($newest !== [])
                <div class="newest" style="--n:{{ count($newest) }}">
                    @foreach ($newest as $item)
                        @include('theme::partials.tale', ['item' => $item, 'as' => 'small', 'level' => 2])
                    @endforeach
                </div>
            @endif
            <div class="depts">
                @if ($chosen)
                    <x-teme::region name="front-sections" />
                @endif
                @foreach ($groups as $items)
                    @include('theme::partials.dept', ['heading' => $items[0]->kicker->name, 'all' => $items[0]->kicker->url, 'items' => $items])
                @endforeach
                @if ($plain !== [])
                    @include('theme::partials.dept', ['heading' => __('Latest stories'), 'all' => null, 'items' => $plain])
                @endif
                @include('theme::partials.beside')
                @include('theme::partials.ad', ['region' => 'ad-front'])
            </div>
            @if ($page->feed->pagination->next !== null)
                <p class="older"><a class="go" href="{{ $page->feed->pagination->next }}">{{ __('More stories') }}</a></p>
            @endif
        @endif
    </div>
@endsection
