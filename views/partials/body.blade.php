{{--
    An article's text, given $html, with three things read from the writing itself, so nothing needs marking up:
    a paragraph that opens with a bold label such as "Key Insight:" is set as a note; headings numbered 1, 2, 3 get
    their number in a ring; and a part whose smaller headings are all questions folds, one question to a line.
    A site can switch all three off. It works on the finished HTML, because what a plugin adds, such as an ad, is only there.
--}}
@php
    // Only tags written the plain, normal way may be rewritten. Comments, scripts, drawings and the like, and a tag with a
    // < or > inside an attribute, are set aside and put back as they were. Text with anything written oddly, or holding a
    // control character, is shown exactly as it came. Words in an attribute, such as a picture's, can then never be taken
    // for a tag and come alive. After any change here run tests/body.php and tests/body-random.php.
    $s = '[\t\n\f\r ]';
    $attribute = '(?:'.$s.'++[^\t\n\f\r "\'<>=/]++(?:'.$s.'*+='.$s.'*+(?:"[^"%1$s]*+"|\'[^\'%1$s]*+\'|[^\t\n\f\r "\'<>=`]++))?+)*+'.$s.'*+/?+>';
    [$attributes, $simple] = [sprintf($attribute, ''), sprintf($attribute, '<>')];
    $raw = 'script|style|textarea|title|iframe|xmp|noembed|noframes|plaintext';
    $own = 'svg|math|noscript';
    [$aside, $odd] = [[], ! ($themeSettings['read_writing'] ?? true)];
    $sealed = preg_match('/[\x00-\x08\x0B\x0E-\x1F]/', $html) !== 0 ? null : preg_replace_callback(
        '~<!--(?!-?>)(?:(?!--!?>).)*+-->'
        .'|<('.$raw.')\b'.$attributes.'(?:(?!</\1|<!--).)*+</\1'.$s.'*+>'
        .'|<('.$own.')\b'.$simple.'(?:[^<]++|</?(?!(?:'.$raw.'|'.$own.')\b)[a-z][a-z0-9:-]*+'.$simple.')*+</\2'.$s.'*+>'
        .'|(?<tag></?(?!(?:'.$raw.'|'.$own.')\b)[a-z][a-z0-9:-]*+'.$attributes.')'
        .'|(?<odd><[a-z/!?])~is',
        function (array $m) use (&$aside, &$odd): string {
            $odd = $odd || ($m['odd'] ?? '') !== '';
            if (($m['tag'] ?? '') !== '' && strpbrk(substr($m[0], 1, -1), '<>') === false) {
                return $m[0];
            }
            $aside[] = $m[0];

            return "\x02".(count($aside) - 1)."\x03";
        },
        $html,
    );
    $plain = $html;
    $html = $odd ? '' : $sealed ?? '';

    $labels = 'Key (?:Insight|Point|Takeaway|Fact)s?|(?:Pro|Quick) Tip|Important Note|Common Mistake|Note|Warning|TL;DR'
        .'|Nota(?: importante)?|Dato (?:clave|curioso)|Punto clave|Consejo(?: práctico| importante| pro)?|Error común'
        .'|(?:Wichtiger |Sprachlicher )?Hinweis|Kernaussage|Praxistipp|Tipp|Häufiger Fehler|Wissenswert|Empfehlung'
        .'|Dica(?: prática)?|Erro comum|Ponto-chave|Point clé|Conseil(?: pratique)?|À noter|Remarque(?: importante)?|Erreur fréquente';
    $html = preg_replace('~<p>\s*<strong>\s*('.$labels.')\s*:?\s*</strong>\s*:?\s*(?=\S)(?!</p>)~iu', '<p class="note"><strong>$1<span class="sr-only">:</span></strong> ', $html) ?? $html;

    $number = '~(<h2\b)([^>]*>)(\s*(?:<(?:strong|b)>)?\s*)(\d{1,3})[.)]\s+~u';
    preg_match_all($number, $html, $found);
    if (count($found[4]) > 2 && array_map('intval', $found[4]) === range(1, count($found[4]))) {
        $html = preg_replace($number, '$1 class="numbered"$2<b aria-hidden="true">$4</b><span class="sr-only">$4. </span>$3', $html) ?? $html;
    }

    // A table wider than the column scrolls by itself, not the page.
    $html = preg_replace('~<table\b.*?</table>~s', '<div class="scroll">$0</div>', $html) ?? $html;

    $whole = function (string $part): bool {
        foreach (['div', 'section', 'details', 'blockquote', 'aside', 'figure', 'ul', 'ol'] as $tag) {
            if (preg_match_all("~<$tag\b~", $part) !== substr_count($part, "</$tag>")) {
                return false;
            }
        }

        return true;
    };
    $parts = preg_split('~(?=<h2\b)~', $html) ?: [$html];
    foreach ($parts as $i => $part) {
        $asked = preg_split('~(?=<h3\b)~', $part) ?: [];
        $opening = array_shift($asked);
        $questions = array_filter($asked, fn (string $q): bool => preg_match('~^<h3\b[^>]*>.*?\?\s*(?:</[a-z]+>\s*)*</h3>\s*\S~su', $q) === 1 && $whole($q));
        if (count($asked) > 1 && count($questions) === count($asked)) {
            $parts[$i] = $opening.implode('', array_map(fn (string $q): string => '<details class="ask"><summary>'.preg_replace('~</h3>~', '</h3></summary>', $q, 1).'</details>', $asked));
        }
    }
    // Text too odd to be read is shown as it came.
    $text = $odd || $sealed === null ? $plain : preg_replace_callback('~\x02(\d+)\x03~', fn (array $m): string => $aside[(int) $m[1]] ?? '', implode('', $parts));
@endphp
<div class="prose">{!! $text ?? $plain !!}</div>
