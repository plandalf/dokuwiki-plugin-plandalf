<?php

use dokuwiki\plugin\plandalf\Markup;

require __DIR__ . '/../Markup.php';
require __DIR__ . '/../conf/metadata.php';

$check = function (bool $ok): void {
    if (!$ok) {
        throw new RuntimeException('Failed at ' . debug_backtrace()[0]['line']);
    }
};

foreach (['admin.plandalf.dev', 'a-b.c.plandalf.dev', 'evil.com', '-a.plandalf.dev', 'x.plandalf.dev/'] as $i => $v) {
    $check(Markup::host($v) === ($i < 2));
    $check((bool)preg_match($meta['host']['_pattern'], $v) === ($i < 2));
}
foreach (['checkout', 'timer timer=../a', 'embed link="x', 'checkout link=x /', 'embed link="bad link"'] as $v) {
    $check(Markup::render(...Markup::parse("{{plandalf>$v}}")) === '');
}
[$kind, $args] = Markup::parse('{{plandalf>checkout link="https://example.org/a/course_2/?x=3" label="<img> & B"'
    . ' frame=bottom align=center size=wide timer=end}}');
$html = Markup::render($kind, $args, 'test');
foreach (['course_2', '&lt;img&gt; &amp; B', 'bottom', 'center', 'wide', 'apply-promo="end"', 'test'] as $v) {
    $check(str_contains($html, $v));
}
$check(!str_contains(Markup::render('checkout', ['link' => 'x', 'class' => '" onclick="']), 'class=""'));
$check(str_contains(Markup::render('timer', ['timer' => 'x', 'frame' => 'bar']), 'frame="bar"'));
$check(str_contains(Markup::render('embed', ['link' => 'x']), 'mount="x"'));
echo "Parser and markup checks passed\n";
