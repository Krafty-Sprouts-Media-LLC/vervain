{{-- What stands beside the stories on the front page and lists: an ad, then what the site puts there, such as the most read. Nothing while both are empty. --}}
@php
    $any = false;
@endphp
@regionHasContent('ad-box')
    @php
        $any = true;
    @endphp
@endregionHasContent
@regionHasContent('beside')
    @php
        $any = true;
    @endphp
@endregionHasContent
@if ($any)
    <aside class="beside" aria-label="{{ __('More to read') }}">
        @include('theme::partials.ad', ['region' => 'ad-box'])
        <x-teme::region name="beside" />
    </aside>
@endif
