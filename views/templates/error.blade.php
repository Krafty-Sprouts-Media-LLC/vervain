{{-- Any other error. It leans on as little as it can, so it has little to fail on itself. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <div class="in">
        <header class="top lost">
            <h1>{{ __('Something went wrong') }}</h1>
            @if (($page->code ?? 500) >= 500)
                <p class="top-say">{{ __('It’s on our side. Try again in a minute.') }}</p>
            @endif
            <a class="pick" href="{{ $site->url }}">{{ __('Go to the home page') }}</a>
        </header>
    </div>
@endsection
