<?php

// What an article's text is read for: notes, numbered headings and questions. Needs only PHP: php tests/body.php
// It runs the code in views/partials/body.blade.php as it is written there.
$view = file_get_contents(__DIR__.'/../views/partials/body.blade.php');
preg_match('/^@php$(.*?)^@endphp$/ms', $view, $code) === 1 || exit("body.blade.php has no code to test.\n");
$read = function (string $html) use ($code): string {
    $themeSettings = [];
    eval($code[1]);

    return $text ?? $plain;
};
$cases = [
    'a label in bold makes a note' => ['<p><strong>Key Insight:</strong> One bite rarely does it.</p>', '<p class="note"><strong>Key Insight<'],
    'the colon may stand outside the bold' => ['<p><strong>Pro Tip</strong>: Dry them well.</p>', 'class="note"'],
    'labels are known in Spanish' => ['<p><strong>Nota importante:</strong> Consulta a tu médico.</p>', 'class="note"'],
    'and in German' => ['<p><strong>Wichtiger Hinweis:</strong> Bitte fragen.</p>', 'class="note"'],
    'and in French, with its space' => ['<p><strong>Point clé :</strong> À retenir.</p>', 'class="note"'],
    'other bold words are left alone' => ['<p><strong>Remove the laces:</strong> then wash.</p>', '!class="note"'],
    'a label with nothing after it is left alone' => ['<p><strong>Key Takeaways</strong></p><ul><li>One</li></ul>', '!class="note"'],
    '1, 2, 3 are numbered' => ['<h2 id="a">1. Dogs</h2><p>x</p><h2 id="b">2. Cats</h2><h2 id="c">3. Birds</h2>', '<h2 class="numbered" id="b"><b aria-hidden="true">2</b><span class="sr-only">2. </span>Cats</h2>'],
    'a run with a gap is not' => ['<h2>1. Dogs</h2><h2>2. Cats</h2><h2>4. Birds</h2>', '!numbered'],
    'a year is not a number' => ['<h2>2024. A year</h2><h2>2025. Another</h2><h2>2026. A third</h2>', '!numbered'],
    'a part of questions folds' => ['<h2>FAQs</h2><h3>Is it safe?</h3><p>Yes.</p><h3>Is it long?</h3><p>No.</p><h2>End</h2><p>x</p>', '<details class="ask"><summary><h3>Is it safe?</h3></summary><p>Yes.</p></details><details'],
    'what follows the questions does not fold' => ['<h2>FAQs</h2><h3>A?</h3><p>1</p><h3>B?</h3><p>2</p><h2>End</h2><p>x</p>', '</details><h2>End</h2>'],
    'one plain heading among them keeps all open' => ['<h2>FAQs</h2><h3>A?</h3><p>1</p><h3>Causes</h3><p>2</p>', '!details'],
    'questions inside a box stay as they are' => ['<h2>X</h2><div><h3>A?</h3><p>1</p></div><h3>B?</h3><p>2</p>', '!details'],
    'a note named in a picture\'s words is not a note' => [$bad = '<p><img src="a.jpg" alt="<p><strong>Note:</strong> <img src=x onerror=alert(1)></p>"></p>', $bad],
    'nor with single quotes' => [$bad = '<img alt=\'<p><strong>Note:</strong> <img src=x onerror=alert(1)></p>\'>', $bad],
    'nor a numbered heading' => [$bad = '<img alt="<h2>1. a</h2><h2>2. b</h2><h2>3. c</h2>">', $bad],
    'nor questions' => [$bad = '<h2>F</h2><img alt=\'<h3>A?</h3>x<h3>B?</h3>y\'>', $bad],
    'a script is never touched' => [$bad = '<script>var t = "<p><strong>Note:</strong> x</p>";</script>', $bad],
    'nor what stands in noscript' => [$bad = '<noscript><p><strong>Note:</strong> x</p></noscript>', $bad],
    'nor a comment' => [$bad = '<!-- <p><strong>Note:</strong> x</p> --><p>x</p>', $bad],
    'nor a sample of code' => [$bad = '<pre><code>&lt;table&gt;</code></pre>', $bad],
    'a tag left open changes nothing' => [$bad = '<p>x</p><img alt="<p><strong>Note:</strong> x</p>', $bad],
    'a stray quote changes nothing' => [$bad = '<img x" alt="a><p><strong>Note:</strong> <img src=x onerror=alert(1)></p>">', $bad],
    'nor a comment closed the odd way' => [$bad = '<!-- a --!><img alt="--><p><strong>Note:</strong> x</p>">', $bad],
    'nor a drawing that names its own end' => [$bad = '<svg><a title="</svg><p><strong>Note:</strong> x</p>"></a></svg>', $bad],
    'nothing is ever taken out of the text' => [$bad = "<p>a <\x02script>alert(1)</script></p><p><strong>Note:</strong> x</p>", $bad],
    'nor is odd white space read as a space' => [$bad = "<img\x0Balt=\"<p><strong>Note:</strong> x</p>\"><img a=\x0B\"><p><strong>Note:</strong> x</p>\">", $bad],
    'nor a drawing with a style that names its own end' => [$bad = '<svg><style><a title="</style><p><strong>Note:</strong> x</p>"></a></style></svg>', $bad],
    'nor one with a title that does' => [$bad = '<svg><title><a id="</title><p><strong>Note:</strong> x</p>"></a></title></svg>', $bad],
    'nor noscript that names its own end' => [$bad = '<noscript><a title="</noscript><p><strong>Note:</strong> x</p>"></a></noscript>', $bad],
    'a plain drawing does not stop the reading' => ['<svg viewBox="0 0 1 1"><path d="M0 0"/></svg><p><strong>Note:</strong> Rest.</p>', '<path d="M0 0"/></svg><p class="note">'],
    'anything odd leaves the whole text as it came' => [$bad = '<p><strong>Note:</strong> Rest.</p><img x"y alt="<p><strong>Note:</strong> x</p>">', $bad],
    'so does a tag left open at the end' => [$bad = '<h2>F</h2><h3>A?</h3><p>1</p><h3>B?</h3><p>2</p><img alt="/>', $bad],
    'a real note beside a bad picture is still a note' => ['<img alt="<p><strong>Note:</strong> x</p>"><p><strong>Note:</strong> y</p>', '<img alt="<p><strong>Note:</strong> x</p>"><p class="note">'],
    'tables are core\'s to frame' => [$bad = '<div class="table-scroll"><table><tr><td>1</td></tr></table></div>', $bad],
    'the text itself is never changed' => ['<p>Plain, with a “quote” &amp; more.</p>', '<p>Plain, with a “quote” &amp; more.</p>'],
];
$wrong = 0;
foreach ($cases as $name => [$html, $want]) {
    $got = $read($html);
    $not = str_starts_with($want, '!');
    if (str_contains($got, ltrim($want, '!')) === $not) {
        $wrong++;
        echo "WRONG: $name\n  $got\n";
    }
}
echo $wrong === 0 ? count($cases)." readings are right.\n" : '';
exit($wrong === 0 ? 0 : 1);
