{{-- Core's pages about writing a comment: the reply page when there is no script, and the answer to a form sent without one. Every word is core's, from $page, so the theme can't misstate what happened. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <div class="in">
        <div class="story alone">
            <header class="top">
                <h1 id="page-h" tabindex="-1">{{ $page->heading }}</h1>
                {{-- Core built each of these lines and escaped the words in it. --}}
                @foreach ($page->lead as $line)
                    <p class="top-say">{!! $line !!}</p>
                @endforeach
                @if ($page->hint !== null)
                    <p class="found">{{ $page->hint }}</p>
                @endif
            </header>
            <div class="comments">
                @if ($page->context !== null)
                    <div class="answered">@include('theme::partials.comment-card', ['comment' => $page->context, 'withReply' => false])</div>
                @endif
                @if ($page->echoHtml !== null)
                    <section class="answered" aria-labelledby="wrote"><h2 id="wrote">{{ __('What you wrote') }}</h2><div class="teme-comment-body">{!! $page->echoHtml !!}</div></section>
                @endif
                @if ($page->keep !== null)
                    <div class="teme-field"><label for="keep">{{ __('Your comment') }}</label><textarea id="keep" rows="6" readonly>{{ $page->keep }}</textarea></div>
                @endif
                @if ($page->form !== null)
                    <x-teme::comment-form :form="$page->form" />
                @endif
                @if ($page->links !== [])
                    <ul class="topics">@foreach ($page->links as $link)<li><a class="pick" href="{{ $link['href'] }}">{{ $link['text'] }}</a></li>@endforeach</ul>
                @endif
            </div>
        </div>
    </div>
@endsection
