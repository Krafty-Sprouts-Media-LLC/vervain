{{-- The search: its field filled in, how many were found and where, then each result with the words that matched. --}}
@extends('theme::layouts.base')

@section('main')
    @php
        $search = $page->search;
        $number = fn (int $count): string => (string) \Illuminate\Support\Number::format($count, locale: app()->getLocale());
        $kinds = $search?->sections ?? [];
    @endphp
    <div class="in">
        <header class="top">
            <h1>{{ $page->subject?->title ?? __('Search') }}</h1>
            <x-teme::search-overlay id="page-search" class="ask" :value="$search?->query ?? ''" />
            <p class="found" role="status">
                @if ($search === null || $search->empty)
                    {{ __('Type a word or two to search the site.') }}
                @elseif ($search->results === [])
                    {{ __('Nothing matched “:query”. Try fewer words, or check the spelling.', ['query' => $search->query]) }}
                @elseif ($search->totalCapped)
                    {{ __('More than :count results', ['count' => $number($search->total)]) }}
                @else
                    {{ $search->total === 1 ? __('1 result') : __(':count results', ['count' => $number($search->total)]) }}
                @endif
            </p>
            @if (count($kinds) > 1)
                <nav class="topics" aria-label="{{ __('Kinds of result') }}">
                    <a class="pick" href="{{ $search->allUrl }}"@if ($search->section === null) aria-current="page"@endif>{{ __('All') }}</a>
                    @foreach ($kinds as $kind)
                        <a class="pick" href="{{ $kind->url }}"@if ($kind->current) aria-current="page"@endif>{{ $kind->label }}</a>
                    @endforeach
                </nav>
            @endif
        </header>
        <div class="listing">
            <div class="rows">
                @if (($search?->results ?? []) === [])
                    <x-teme::items type="post" :limit="4" partial="partials.others" />
                @endif
                @foreach ($search?->results ?? [] as $result)
                    @include('theme::partials.tale', ['item' => $result->item, 'as' => 'row', 'snippet' => $result->snippetHtml, 'level' => 2])
                    <x-teme::between-items :after="$loop->iteration" :last="$loop->last" />
                @endforeach
                @include('theme::partials.pages', ['pagination' => $page->pagination])
            </div>
            @include('theme::partials.beside')
        </div>
    </div>
@endsection
