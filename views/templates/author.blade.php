{{-- A writer: their picture, their name and what they chose to say of themselves, then their stories. --}}
@extends('theme::layouts.base')

@section('main')
    <div class="in">
        <header class="top writer">
            @if ($page->subject?->image !== null)
                <x-teme::image :id="$page->subject->image->id" context="avatar" :decorative="true" />
            @endif
            <div>
                <h1>{{ $page->subject?->title }}</h1>
                @foreach (array_filter([$page->subject?->role, $page->subject?->description, $page->subject?->coverage]) as $words)
                    <p class="top-say">{{ $words }}</p>
                @endforeach
                @if (($page->subject?->links ?? []) !== [])
                    <ul class="topics">@foreach ($page->subject->links as $link)<li><a class="pick" href="{{ $link->url }}" rel="me noopener">{{ $link->label }}</a></li>@endforeach</ul>
                @endif
            </div>
        </header>
        @if ($page->items === [])
            <p class="nothing">{{ __('Nothing here yet.') }}</p>
        @else
            @include('theme::partials.listing', ['items' => $page->items, 'pagination' => $page->pagination, 'level' => 2])
        @endif
    </div>
@endsection
