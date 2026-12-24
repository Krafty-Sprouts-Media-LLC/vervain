{{-- Nothing at this address: said plainly, with a search, the way home and the newest stories. No ads, because there is nothing to read. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <div class="in">
        <header class="top lost">
            <h1>{{ __('We couldn’t find that page') }}</h1>
            <p class="top-say">{{ __('It may have moved, or the address may have a typo. Try a search, or start from the home page.') }}</p>
            <x-teme::search-overlay id="page-search" class="ask" />
            <a class="pick" href="{{ $language->home ?? $site->url }}">{{ __('Go to the home page') }}</a>
        </header>
        @if (($page->latest ?? []) !== [])
            <section aria-labelledby="newest">
                <div class="head"><h2 id="newest">{{ __('Latest stories') }}</h2></div>
                <div class="three">
                    @foreach (array_slice($page->latest, 0, 3) as $item)
                        @include('theme::partials.card', ['item' => $item])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
