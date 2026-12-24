{{--
    A story as a picture and its words, given $item. $as is how it is laid out: "lead" at the top of the front page,
    "small" with a little picture, "row" for a line of a list, or nothing, when the section it stands in decides. $words shows the excerpt someone
    wrote and $snippet the words a search matched, as core's safe HTML, $section its section's name, $level its heading's level and $priority loads its picture first.
    In a large place a story with no picture is a title on a tint, so it is marked "bare".
--}}
<article class="tale{{ ($as ?? '') === '' ? '' : ' '.$as }}{{ $item->image === null ? ' bare' : '' }}">
    @include('theme::partials.pic', ['item' => $item, 'context' => match ($as ?? '') { 'lead' => 'lead', 'small' => 'thumb', 'row' => 'row', default => 'card' }, 'priority' => $priority ?? false])
    <div class="tale-text">
        <h{{ $level ?? 3 }}><a href="{{ $item->url }}">@include('theme::partials.name', ['title' => $item->title])</a></h{{ $level ?? 3 }}>
        @if (($snippet ?? '') !== '')
            <p class="say match">{!! $snippet !!}</p>
        @elseif (($words ?? false) && ($item->standfirst ?? '') !== '')
            <p class="say">{{ $item->standfirst }}</p>
        @endif
        @include('theme::partials.under', ['item' => $item, 'section' => $section ?? true])
    </div>
</article>
