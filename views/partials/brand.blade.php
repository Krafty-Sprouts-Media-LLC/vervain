{{-- The site's logo or its name, as a link home. --letters is the name's length, which sizes it to stay on one line. Beside its name the logo is decoration, so the name isn't read twice. --}}
@php($named = $site->logo === null || (bool) ($themeSettings['show_name_with_logo'] ?? false))
<a class="brand" href="{{ $language->home ?? $site->url }}" style="--letters:{{ max(8, mb_strlen($site->name)) }}">@if ($site->logo !== null)<x-teme::image :id="$site->logo->id" context="logo" :alt="$site->logo->alt" :decorative="$named" />@endif @if ($named)<span>{{ $site->name }}</span>@endif</a>
