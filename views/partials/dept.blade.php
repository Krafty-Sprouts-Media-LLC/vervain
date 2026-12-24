{{--
    A section of the front page, given $heading, $items and, when they share one, $all, the section's address. Its first
    story is the large one. How it is laid out comes from its place on the page (theme.css): sections take turns, and
    two with a single story each stand side by side.
--}}
<section class="dept{{ count($items) === 1 ? ' one' : '' }}">
    @if (($heading ?? '') !== '')
        <div class="head">
            <h2>{{ $heading }}</h2>
            @if (($all ?? null) !== null)
                <a href="{{ $all }}">{{ __('All :section', ['section' => $heading]) }}</a>
            @endif
        </div>
    @endif
    <div class="set">
        @foreach ($items as $item)
            @include('theme::partials.tale', ['item' => $item, 'words' => $loop->first, 'section' => ($all ?? null) === null, 'level' => ($heading ?? '') === '' ? 2 : 3])
            <x-teme::between-items :after="$loop->iteration" :last="$loop->last" />
        @endforeach
    </div>
</section>
