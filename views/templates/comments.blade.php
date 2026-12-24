{{-- A later page of an item's comments: which story, the way back to it, then the thread and the form. Its first page is the story itself. --}}
@extends('theme::layouts.base')

@section('main')
    <div class="in">
        <div class="story alone">
            <header class="top">
                <h1>{{ __('Comments on “:title”', ['title' => $page->title]) }}</h1>
                <p class="found">{{ __('Page :current of :total', ['current' => $page->comments->current, 'total' => $page->comments->total]) }}</p>
                <p class="topics"><a class="pick" href="{{ $page->url }}">{{ __('Read the story') }}</a></p>
            </header>
            @include('theme::partials.comments', ['comments' => $page->comments])
        </div>
    </div>
@endsection
