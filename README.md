# Plandalf for DokuWiki

Add Buy buttons, inline Checkouts and Deadline timers to wiki pages. Sellers need a Plandalf account. Free for your first $2k in sales.

Setup guide with screenshots: https://plandalf.com/docs/websites/dokuwiki

Download [plandalf-1.0.0.zip](https://github.com/plandalf/dokuwiki-plugin-plandalf/releases/download/v1.0.0/plandalf-1.0.0.zip). Use Admin > Extension Manager > Manual Install to upload it. Tested with Mort 2026-07-14d and PHP 8.4.19.

In Admin > Configuration Settings, find Plandalf. Set the shop host (default admin.plandalf.dev). Deadline timers need your shop's own Plandalf host. Choose Live or Test for the default mode. Add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account. Without both the checkout is live even when you choose Test.

Choose Plandalf in the editor toolbar or paste one tag per line. Replace course with the Checkout link or slug and launch with the Timer slug. A pasted HTTP or HTTPS link uses its final path segment. Use letters, digits, underscores and hyphens in slugs. Editors see a message for invalid or missing slugs. Check the destination yourself, since the plugin cannot verify a slug exists.

~~~
{{plandalf>checkout link="course" label="Join for $249" frame="modal" size="standard" align="left" class="button" timer="launch" mode="live"}}
{{plandalf>embed link="course"}}
{{plandalf>timer timer="launch" frame="bar"}}
~~~

* Button text (label) defaults to Buy now. CSS class (class) defaults to button. Omit timer unless applying a Deadline timer.
* Opens as (frame) uses modal (Centred box), slideout (Panel from the side), bottom (Sheet from the bottom) or fullscreen (Full screen).
* Checkout size (size) uses standard (Standard), compact (Compact), wide (Wide) or fullscreen (Full screen).
* Alignment (align) uses left (Left), center (Centre) or right (Right).
* Shows as (timer frame) uses inline (In the page), bar (Floating bar) or banner (Strip at the top of the page).
* Mode (mode) on either Checkout uses live (Live) or test (Test). Omit for Site default.

The visitor's browser loads https://admin.plandalf.dev/js/plandalf-sdk.js from Plandalf using your selected host once on pages with an element. Load on every page includes plain wiki pages and defaults to off. No server requests or API key. Review [content security policy requirements](https://plandalf.com/docs/help/troubleshooting#csp). Remove wiki tags before uninstalling to avoid ordinary wiki link or media rendering.

GPL-2.0-only. Run ./test.sh with PHP and PHP_CodeSniffer 4 installed. Build with ./package.sh.
