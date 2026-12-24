{{-- Share this story, given $title and $url: three plain links, and a Copy link button that the script shows. --}}
@php
    $address = str_starts_with($url, 'http') ? $url : rtrim($site->url, '/').'/'.ltrim($url, '/');
    [$u, $t] = [rawurlencode($address), rawurlencode($title)];
    $places = [
        'facebook' => ['Facebook', "https://www.facebook.com/sharer/sharer.php?u=$u"],
        'x' => ['X', "https://x.com/intent/post?url=$u&text=$t"],
        'pinterest' => ['Pinterest', "https://www.pinterest.com/pin/create/button/?url=$u&description=$t"],
    ];
@endphp
<div class="share" role="group" aria-labelledby="share">
    <span id="share">{{ __('Share') }}</span>
    @foreach ($places as $network => [$name, $link])
        <a class="pick" href="{{ $link }}" target="_blank" rel="noopener nofollow">@include('theme::partials.mark', ['network' => $network])<span class="sr-only">{{ __('Share on :name', ['name' => $name]) }}</span></a>
    @endforeach
    <button class="pick" type="button" data-copy="{{ $address }}" data-done="{{ __('Link copied') }}" hidden>{{ __('Copy link') }}</button>
    <span class="sr-only" role="status"></span>
</div>
