{{-- A story in a row of three, given $item. With no picture, the first letter or number of its title stands in, so the row stays even. --}}
<article class="card">
    <a class="pic{{ $item->image === null ? ' none' : '' }}" href="{{ $item->url }}" tabindex="-1" aria-hidden="true">@if ($item->image !== null)<x-teme::image :id="$item->image->id" context="card" :decorative="true" />@else<span>{{ preg_match('/\p{N}+|\p{L}/u', $item->title, $first) === 1 ? mb_strtoupper($first[0]) : '' }}</span>@endif</a>
    <h3><a href="{{ $item->url }}">@include('theme::partials.name', ['title' => $item->title])</a></h3>
    <p class="under">@if ($item->kicker !== null)<a href="{{ $item->kicker->url }}">{{ $item->kicker->name }}</a>@endif <time datetime="{{ $item->published->format(DATE_ATOM) }}">{{ $item->publishedText }}</time></p>
</article>
