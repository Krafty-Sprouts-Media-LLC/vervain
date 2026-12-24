{{-- The newest stories that aren't on the page yet, given $items, under a heading of their own. Nothing when there are none. --}}
@php
    $shown = (array) request()->attributes->get('vervain.shown', []);
    $others = array_slice(array_values(array_filter([...$items], fn ($item): bool => ! in_array($item->url, $shown, true))), 0, 4);
@endphp
@if ($others !== [])
    <div class="head"><h2>{{ __('Latest stories') }}</h2></div>
    @foreach ($others as $item)
        @include('theme::partials.tale', ['item' => $item, 'as' => 'row', 'words' => true, 'level' => 3])
    @endforeach
@endif
