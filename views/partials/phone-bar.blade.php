{{-- The bar on small screens: Menu, the site's name, Search. Both buttons open the side menu; the script moves Search to its field. The link is for a browser that has neither popovers nor script. --}}
<header class="bar">
    <button type="button" popovertarget="menu"><svg class="line" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg><span class="sr-only">{{ __('Menu') }}</span></button>
    <noscript><a href="#menu">{{ __('Menu') }}</a></noscript>
    @include('theme::partials.brand')
    <button type="button" popovertarget="menu" data-find><svg class="line" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4.5 4.5"/></svg><span class="sr-only">{{ __('Search') }}</span></button>
</header>
