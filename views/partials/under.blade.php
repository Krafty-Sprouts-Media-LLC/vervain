{{-- The small line under a story's title, given $item: its section, unless $section is false, and its date. --}}
<p class="under">@if (($section ?? true) && $item->kicker !== null)<a href="{{ $item->kicker->url }}">{{ $item->kicker->name }}</a>@endif <time datetime="{{ $item->published->format(DATE_ATOM) }}">{{ $item->publishedText }}</time></p>
