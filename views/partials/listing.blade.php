{{--
    A list of stories, given $items, $pagination and $level, its titles' heading level: one large story first when $lead
    is true, then a story to a line with what the site puts beside them, then the numbered pages. $section shows each
    story's section. A list of one is filled out with the newest stories from elsewhere, so the page isn't left hollow.
--}}
@php
    $first = ($lead ?? false) && $items !== [] && $items[0]->image !== null ? array_shift($items) : null;
    $alone = $items === [] && $first !== null;
    request()->attributes->set('vervain.shown', array_map(fn ($item): string => $item->url, [...($first === null ? [] : [$first]), ...$items]));
@endphp
@if ($first !== null)
    @include('theme::partials.tale', ['item' => $first, 'as' => 'lead', 'words' => true, 'level' => $level, 'section' => $section ?? true, 'priority' => true])
    <x-teme::between-items :after="1" :last="$items === []" />
@endif
<div class="listing">
    <div class="rows">
        @if ($alone)
            <x-teme::items :type="$first->type" :limit="5" partial="partials.others" />
        @endif
        @foreach ($items as $item)
            @include('theme::partials.tale', ['item' => $item, 'as' => 'row', 'words' => true, 'level' => $level, 'section' => $section ?? true])
            <x-teme::between-items :after="$loop->iteration + ($first === null ? 0 : 1)" :last="$loop->last" />
        @endforeach
        @include('theme::partials.pages', ['pagination' => $pagination])
    </div>
    @include('theme::partials.beside')
</div>
