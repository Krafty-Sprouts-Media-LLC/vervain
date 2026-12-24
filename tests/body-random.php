<?php

// Random hostile text, judged by PHP's own HTML parser: reading an article may add frames and labels, but never bring a
// picture, script or handler to life that wasn't there. php tests/body-random.php [how many] [seed]
$view = file_get_contents(getenv('VERVAIN_BODY') ?: __DIR__.'/../views/partials/body.blade.php');
preg_match('/^@php$(.*?)^@endphp$/ms', $view, $code) === 1 || exit("body.blade.php has no code to test.\n");
$read = function (string $html) use ($code): string {
    eval($code[1]);

    return $text ?? $plain;
};
$bits = ['<p>', '</p>', '<strong>', '</strong>', 'Note:', ' x ', '<h2>', '</h2>', '1. ', '2. ', '3. ', '<h3>', '</h3>', 'A?', '<table>', '</table>', '<tr><td>', '</td></tr>',
    '<img src=x onerror=1>', '<img alt="', "<img alt='", '<a title="', '<a title=', '<p id="', '"', "'", '>', '">', "'>", '<', '=', ' ', '/', '/>', "\n", "\x0B", "\x02", "\x03", '&lt;', '`',
    '<!--', '-->', '--!>', '<!-->', '<![CDATA[', ']]>', '<?', '</', '<svg>', '</svg>', '<math>', '</math>', '<noscript>', '</noscript>', '<style>', '</style>', '<title>', '</title>',
    '<textarea>', '</textarea>', '<script>', '</script>', '<iframe>', '</iframe>', '<template>', '</template>', '<select>', '</select>', '<pre>', '</pre>', '<foreignObject>', '</foreignObject>', '<plaintext>', '<desc>', '</desc>', '<mi>', '</mi>'];
$whole = ['<p><strong>Note:</strong> x</p>', '<table><tr><td>1</td></tr></table>', '<h2>1. a</h2><h2>2. b</h2><h2>3. c</h2>', '<h2>F</h2><h3>A?</h3><p>1</p><h3>B?</h3><p>2</p>', '<p><strong>Note:</strong> <img src=x onerror=1></p>', '<table><img src=x onerror=1></table>'];
$live = function (string $html): array {
    $found = [];
    foreach (Dom\HTMLDocument::createFromString('<!doctype html><body>'.$html, LIBXML_NOERROR)->querySelectorAll('img, script, iframe, style, [onerror]') as $element) {
        $marks = [];
        foreach ($element->attributes as $attribute) {
            $marks[] = $attribute->name.'='.$attribute->value;
        }
        $found[] = $element->localName.' '.implode(' ', $marks);
    }
    sort($found);

    return $found;
};
$many = (int) ($argv[1] ?? 10000);
mt_srand((int) ($argv[2] ?? 1));
$changed = $wrong = 0;
for ($i = 0; $i < $many; $i++) {
    $html = '';
    for ($n = mt_rand(2, 14); $n > 0; $n--) {
        $html .= mt_rand(0, 3) === 0 ? $whole[array_rand($whole)] : $bits[array_rand($bits)];
    }
    $got = $read($html);
    if ($got === $html) {
        continue;
    }
    $changed++;
    if (($out = getenv('VERVAIN_PAIRS')) !== false) {
        file_put_contents($out, json_encode([$html, $got], JSON_INVALID_UTF8_SUBSTITUTE)."\n", FILE_APPEND);
    }
    if ($live($html) !== $live($got)) {
        $wrong++;
        echo $wrong < 4 ? 'WRONG: '.json_encode($html)."\n    -> ".json_encode($got)."\n" : '';
    }
}
echo "$many random texts, $changed restyled, $wrong brought something to life.\n";
exit($wrong === 0 && $changed > 0 ? 0 : 1);
