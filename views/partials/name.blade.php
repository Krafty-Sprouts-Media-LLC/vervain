{{-- A title, given $title: the words after its first colon are set softer, so a long one reads in two steps, unless the site has switched that off. --}}
@if (($themeSettings['soft_titles'] ?? true) && preg_match('/^(.{3,70}?\s?:)\s+(.+)$/us', $title, $parts) === 1){{ $parts[1] }} <i>{{ $parts[2] }}</i>@else{{ $title }}@endif
