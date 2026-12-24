{{-- A Featured posts card, given $heading, $items and $images. With pictures off it is a numbered list, as for the most read; with them on, small pictures beside the titles. --}}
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
