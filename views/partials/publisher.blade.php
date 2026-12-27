{{-- Who publishes the site, under the top ad, opening the list of its sister sites. The name is a theme setting and the sites are the menu in the Publisher line place. It opens with no script. --}}
@php
    $publisher = trim((string) ($themeSettings['publisher'] ?? ''));
    $sisters = array_values(array_filter($navigation['network'] ?? [], fn (array $item): bool => ($item['url'] ?? null) !== null));
    $line = $publisher === '' ? '' : str_replace('|', '<b>'.e($publisher).'</b>', e(__('A :name publication', ['name' => '|'])));
@endphp
@if ($line !== '')
    <div class="in">
        <div class="publisher">
            @if ($sisters !== [])
                <details>
                    <summary><span>{!! $line !!}</span></summary>
                    <nav aria-label="{{ __('Our publications') }}">
                        <ul>
                            @foreach ($sisters as $item)
                                <li><a href="{{ $item['url'] }}"@if ($item['current']) aria-current="true"@endif @if ($item['opensNewTab']) target="_blank" rel="noopener"@endif>{{ $item['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </nav>
                </details>
            @else
                <p><span>{!! $line !!}</span></p>
            @endif
        </div>
    </div>
@endif
