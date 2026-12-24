{{-- A section, a tag, a type or a date: its name, what the site says of it and its topics, then its stories, the newest one large on the first page. --}}
@extends('theme::layouts.base')

@section('main')
    <div class="in">
        <header class="top">
            @include('theme::partials.trail', ['crumbs' => $page->breadcrumbs])
            <h1>{{ $page->heading ?? $page->subject?->title ?? $site->name }}</h1>
            @if ($page->introHtml !== null)
                <div class="top-say prose">{!! $page->introHtml !!}</div>
            @elseif (($page->subject?->description ?? '') !== '')
                <p class="top-say">{{ $page->subject->description }}</p>
            @endif
            @include('theme::partials.topics', ['subject' => $page->subject])
        </header>
        @if ($page->items === [])
            <p class="nothing">{{ __('Nothing here yet.') }}</p>
        @else
            @include('theme::partials.listing', ['items' => $page->items, 'pagination' => $page->pagination, 'level' => 2, 'lead' => $page->pagination->previous === null, 'section' => $page->subject?->taxonomy !== 'category' || $page->subject->children !== []])
        @endif
    </div>
@endsection
