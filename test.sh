#!/bin/sh
set -eu
for f in *.php conf/*.php lang/en/*.php tests/*.php; do php -l "$f"; done
php tests/check.php
# DokuWiki requires global class names with underscores for its entry points.
lint=.sandbox/lint/vendor/bin/phpcs
test -x "$lint" || lint=phpcs
"$lint" --standard=PSR12 --exclude=PSR1.Classes.ClassDeclaration,Squiz.Classes.ValidClassName *.php conf lang tests
