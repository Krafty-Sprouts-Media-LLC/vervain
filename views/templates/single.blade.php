{{--
    An article: its title, who wrote it and the share icons across the top, then its picture and text in one wide
    column, with what the site puts beside it. A wide picture is as wide as the text. A tall or square one is shown
    whole, and a small one at its own size. With no picture the text begins at once.
--}}
@extends('theme::layouts.base')

@section('main')
    @php
        ob_start();
    @endphp
    @if ($page->lead !== null && $page->leadIsFeatured)<x-teme::image :id="$page->lead->id" context="feature" :priority="true" :alt="$page->lead->alt" :decorative="$page->lead->decorative" />@endif
    @php
        $picture = trim((string) ob_get_clean());
        $side = fn (string $name): int => preg_match('/\b'.$name.'="(\d+)"/', $picture, $m) === 1 ? (int) $m[1] : 0;
        [$wide, $high] = [$side('width'), $side('height')];
        $shape = $wide > 0 && $high > 0 ? ($wide < 640 ? 'small' : ($wide / $high < 1.25 ? 'tall' : 'wide')) : 'wide';
        $caption = trim(($page->lead->caption ?? '').' '.($page->lead->credit ?? ''));
        $beside = false;
        $level = $isFront ? 2 : 1;
    @endphp
    @regionHasContent('beside')
        @php
            $beside = true;
        @endphp
    @endregionHasContent
    @regionHasContent('ad-beside')
        @php
            $beside = true;
        @endphp
    @endregionHasContent
    <div class="in">
        <article class="story{{ $beside ? '' : ' alone' }}">
            <header class="story-head">
                @if (count($page->breadcrumbs ?? []) > 1)
                    <nav aria-label="{{ __('Breadcrumb') }}">
                        <ol class="trail">@foreach (array_slice($page->breadcrumbs, 0, -1) as $crumb)<li><a href="{{ $crumb->url }}">{{ $crumb->name }}</a></li>@endforeach</ol>
                    </nav>
                @endif
                <x-teme::around-title where="before" />
                <h{{ $level }}>@include('theme::partials.name', ['title' => $page->title])</h{{ $level }}>
                <x-teme::around-title where="after" />
                @if (($page->standfirst ?? '') !== '')
                    <p class="standfirst">{{ $page->standfirst }}</p>
                @endif
                <div class="signed">
                    <p>@include('theme::partials.authors', ['authors' => $page->authors]) <span><time datetime="{{ $page->published->format(DATE_ATOM) }}">{{ $page->publishedText }}</time>@if ($page->updatedText !== null && $page->updated !== null), {{ __('updated') }} <time datetime="{{ $page->updated->format(DATE_ATOM) }}">{{ $page->updatedText }}</time>@endif</span></p>
                    @include('theme::partials.share', ['title' => $page->title, 'url' => $page->url])
                </div>
            </header>
            <div class="story-main">
                @if ($picture !== '')
                    <figure class="lead-pic {{ $shape }}">{!! $picture !!}@if ($caption !== '')<figcaption>{{ $caption }}</figcaption>@endif</figure>
                @endif
                @include('theme::partials.fields', ['fields' => $page->shownFields('before')])
                @include('theme::partials.body', ['html' => $page->bodyHtml])
                @include('theme::partials.fields', ['fields' => $page->shownFields('after')])
                @if ($page->tags !== [])
                    <ul class="tags" aria-label="{{ __('Tags') }}">@foreach ($page->tags as $tag)<li><a class="pick" href="{{ $tag->url }}" rel="tag">{{ $tag->name }}</a></li>@endforeach</ul>
                @endif
                @include('theme::partials.author-box', ['authors' => $page->authors])
                <x-teme::region name="after-content" />
            </div>
            @if ($beside)
                <aside class="story-side" aria-label="{{ __('More to read') }}">
                    <x-teme::region name="beside" />
                    @include('theme::partials.ad', ['region' => 'ad-beside'])
                </aside>
            @endif
        </article>
        @if ($page->related !== [])
            @php
                $near = array_column($page->related, 'item');
                $from = array_unique(array_map(fn ($item): string => (string) $item->kicker?->url, $near));
                $shared = count($from) === 1 && $near[0]->kicker !== null ? $near[0]->kicker : null;
            @endphp
            <section class="more" aria-labelledby="more">
                <div class="head">
                    <h2 id="more">{{ $shared !== null ? __('More in :section', ['section' => $shared->name]) : __('Keep reading') }}</h2>
                    @if ($shared !== null)
                        <a href="{{ $shared->url }}">{{ __('All :section', ['section' => $shared->name]) }}</a>
                    @endif
                </div>
                <div class="three">
                    @foreach ($near as $item)
                        @include('theme::partials.card', ['item' => $item])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
