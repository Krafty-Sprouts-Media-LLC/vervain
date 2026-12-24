<?php

// What an article's text is read for: notes, numbered headings and questions. Needs only PHP: php tests/body.php
// It runs the code in views/partials/body.blade.php as it is written there.
$view = file_get_contents(__DIR__.'/../views/partials/body.blade.php');
preg_match('/^@php$(.*?)^@endphp$/ms', $view, $code) === 1 || exit("body.blade.php has no code to test.\n");
$read = function (string $html) use ($code): string {
    eval($code[1]);

    return implode('', $parts);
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
    'a table gets a frame to scroll in' => ['<table><tr><td>1</td></tr></table>', '<div class="scroll"><table><tr><td>1</td></tr></table></div>'],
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
