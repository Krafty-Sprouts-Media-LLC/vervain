{{-- The numbered pages of a list, given $pagination: Previous, 1 … 11 12 13 … 24, Next. Small screens leave out the numbers two away. Nothing when there is one page.
    $label names them, and $back and $on word Previous and Next, for a list such as comments that runs oldest first. --}}
@php
    $numbers = $pagination->pages();
@endphp
@if ($pagination->previous !== null || $pagination->next !== null)
    <nav class="pages" aria-label="{{ $label ?? __('Pages') }}">
        @if ($pagination->previous !== null)
            <a class="pick step" rel="prev" href="{{ $pagination->previous }}">{{ $back ?? __('Previous') }}</a>
        @endif
        @if ($numbers !== [])
            <ol>
                @foreach ($numbers as $number)
                    <li @if (! $loop->first && ! $loop->last && $number['number'] !== null && abs($number['number'] - $pagination->current) > 1) class="far"@endif>@if ($number['number'] === null)<span aria-hidden="true">…</span>@elseif ($number['current'])<span class="pick" aria-current="page">{{ $number['number'] }}</span>@else<a class="pick" href="{{ $number['url'] }}">{{ $number['number'] }}</a>@endif</li>
                @endforeach
            </ol>
        @endif
        @if ($pagination->next !== null)
            <a class="pick step" rel="next" href="{{ $pagination->next }}">{{ $on ?? __('Next') }}</a>
        @endif
    </nav>
@endif
