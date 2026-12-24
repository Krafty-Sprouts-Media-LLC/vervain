{{-- A plain page, such as About or Contact: its title and its text in one column, with no ads, no writer and nothing beside it. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <div class="in">
        <article class="story alone">
            <header class="story-head">
                @include('theme::partials.trail', ['crumbs' => $page->breadcrumbs])
                <x-teme::around-title where="before" />
                <h{{ $isFront ? 2 : 1 }}>{{ $page->title }}</h{{ $isFront ? 2 : 1 }}>
                <x-teme::around-title where="after" />
                @if (($page->standfirst ?? '') !== '')
                    <p class="standfirst">{{ $page->standfirst }}</p>
                @endif
            </header>
            <div class="story-main">
                @if ($page->lead !== null && $page->leadIsFeatured)
                    <figure class="lead-pic"><x-teme::image :id="$page->lead->id" context="feature" :priority="true" :alt="$page->lead->alt" :decorative="$page->lead->decorative" /></figure>
                @endif
                @include('theme::partials.fields', ['fields' => $page->shownFields('before')])
                @include('theme::partials.body', ['html' => $page->bodyHtml])
                @include('theme::partials.fields', ['fields' => $page->shownFields('after')])
                @include('theme::partials.comments', ['comments' => $page->comments])
            </div>
        </article>
    </div>
@endsection
