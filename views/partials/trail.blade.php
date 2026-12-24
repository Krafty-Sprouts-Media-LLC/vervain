{{-- The way back up, given $crumbs, a breadcrumb trail whose last step is the page itself, which is left out. --}}
@if (count($crumbs ?? []) > 1)
    <nav aria-label="{{ __('Breadcrumb') }}">
        <ol class="trail">@foreach (array_slice($crumbs, 0, -1) as $crumb)<li><a href="{{ $crumb->url }}">{{ $crumb->name }}</a></li>@endforeach</ol>
    </nav>
@endif
