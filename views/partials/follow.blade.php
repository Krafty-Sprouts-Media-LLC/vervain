{{-- The site's social links, from the menu in the Follow icons place. A link with no mark of its own shows its words. Teme doesn't name Pinterest or Telegram, so those are read from the address (see FINDINGS.md). --}}
@if (($navigation['social'] ?? []) !== [])
    <div class="follow">
        <p>{{ __('Follow us') }}</p>
        <ul>
            @foreach ($navigation['social'] as $item)
                @if (($item['url'] ?? null) !== null)
                    @php
                        $host = (string) preg_replace('/^www\./', '', (string) parse_url($item['url'], PHP_URL_HOST));
                        $network = $item['network'] ?? (str_starts_with($host, 'pinterest.') || $host === 'pin.it' ? 'pinterest' : ($host === 't.me' ? 'telegram' : ''));
                        $mark = trim(view('theme::partials.mark', ['network' => $network])->render());
                    @endphp
                    <li><a href="{{ $item['url'] }}" rel="me noopener"@if ($item['opensNewTab']) target="_blank"@endif>{!! $mark !!}<span @if ($mark !== '') class="sr-only"@endif>{{ $item['label'] }}</span></a></li>
                @endif
            @endforeach
        </ul>
    </div>
@endif
