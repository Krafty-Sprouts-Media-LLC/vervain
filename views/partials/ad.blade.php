{{-- A place for an ad, given $region, its region's slug. Its space is held before the ad arrives, so the page doesn't jump. Nothing while the region is empty. --}}
@regionHasContent($region)
    <div class="ad {{ $region }}">
        <p>{{ __('Advertisement') }}</p>
        <x-teme::region :name="$region" />
    </div>
@endregionHasContent
