{{--
    A Featured posts card, given $heading, $items, $images and $region. In the Front page sections region it is a section
    of the front page, without the stories already shown above it. Anywhere else it is a list: numbered with pictures
    off, as for the most read, and with small pictures beside the titles when they are on.
--}}
@php
    $isSection = ($region ?? '') === 'front-sections';
    if ($isSection) {
        $shown = (array) request()->attributes->get('vervain.shown', []);
        $fresh = array_values(array_filter($items, fn ($item): bool => ! in_array($item->url, $shown, true)));
        // A section never disappears: with nothing new, it keeps its newest story.
        $items = $fresh !== [] ? $fresh : array_slice($items, 0, 1);
        $places = array_unique(array_map(fn ($item): string => (string) $item->kicker?->url, $items));
        $all = count($places) === 1 && $places[0] !== '' ? $places[0] : null;
        $heading ??= $all !== null ? $items[0]->kicker->name : null;
        request()->attributes->set('vervain.shown', [...$shown, ...array_map(fn ($item): string => $item->url, $items)]);
    }
@endphp
@if ($isSection && $items !== [])
    @include('theme::partials.dept', ['heading' => $heading, 'all' => $all, 'items' => $items])
@elseif (! $isSection)
    <section class="list{{ $images ? '' : ' ranks' }}">
        @if ($heading !== null)
            <h2>{{ $heading }}</h2>
        @endif
        @if ($items !== [])
            <{{ $images ? 'ul' : 'ol' }}>
                @foreach ($items as $item)
                    <li>@if ($images && $item->image !== null)<x-teme::image :id="$item->image->id" context="thumb" :decorative="true" />@endif<a href="{{ $item->url }}">@include('theme::partials.name', ['title' => $item->title])</a></li>
                @endforeach
            </{{ $images ? 'ul' : 'ol' }}>
        @endif
    </section>
@endif
