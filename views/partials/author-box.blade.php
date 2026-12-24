{{-- About each person an article credits who has written a bio, given $authors. --}}
@foreach ($authors as $author)
    @if (($author->bio ?? '') !== '')
        <section class="about" aria-labelledby="about-{{ $loop->index }}">
            @if ($author->picture !== null)
                <img src="{{ $author->picture['url'] }}" alt="" width="64" height="64" loading="lazy">
            @endif
            <div>
                <h2 id="about-{{ $loop->index }}">@if ($author->url !== '')<a href="{{ $author->url }}">{{ $author->name }}</a>@else{{ $author->name }}@endif</h2>
                <p>{{ $author->bio }}</p>
            </div>
        </section>
    @endif
@endforeach
