{{-- Every page's frame: the green side menu, then the page beside it: the top ad, the publisher's line, the one <main> and the foot. On small screens a bar opens the same menu. A page with nothing to read sets a "no-ads" section and has no ad. --}}
<x-teme::document>
    @include('theme::partials.menu')
    @include('theme::partials.phone-bar')
    <div class="page">
        @includeWhen(! $__env->hasSection('no-ads'), 'theme::partials.ad', ['region' => 'ad-top'])
        @include('theme::partials.publisher')
        <main id="main" tabindex="-1">
            @if ($isFront)
                <h1 class="sr-only">{{ $site->name }}</h1>
            @endif
            @yield('main')
        </main>
        @include('theme::partials.foot')
    </div>
</x-teme::document>
