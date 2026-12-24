{{-- A story in a row of three, given $item. --}}
<article class="card">
    @include('theme::partials.pic', ['item' => $item, 'context' => 'card'])
    <h3><a href="{{ $item->url }}">@include('theme::partials.name', ['title' => $item->title])</a></h3>
    @include('theme::partials.under', ['item' => $item])
</article>
