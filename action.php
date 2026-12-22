<?php

use dokuwiki\Extension\ActionPlugin;
use dokuwiki\Extension\Event;
use dokuwiki\Extension\EventHandler;
use dokuwiki\plugin\plandalf\Markup;

class action_plugin_plandalf extends ActionPlugin
{
    public function register(EventHandler $controller)
    {
        $controller->register_hook('TPL_CONTENT_DISPLAY', 'BEFORE', $this, 'display');
        $controller->register_hook('TOOLBAR_DEFINE', 'AFTER', $this, 'toolbar');
    }

    public function toolbar(Event $event)
    {
        $buttons = [];
        foreach (
            [
                ['linkextern.png', 'Buy button opens a Checkout', 'checkout link="" label="Buy now"'],
                ['link.png', 'Checkout on the page displays a Checkout here', 'embed link=""'],
                ['chars.png', 'Deadline timer shows time remaining', 'timer timer="" frame="inline"'],
            ] as [$icon, $title, $tag]
        ) {
            $buttons[] = ['type' => 'insert', 'icon' => $icon, 'title' => $title, 'insert' => "{{plandalf>$tag}}"];
        }
        $event->data[] = [
            'type' => 'picker', 'title' => 'Plandalf', 'icon' => DOKU_BASE . 'lib/plugins/plandalf/toolbar.png',
            'list' => $buttons,
        ];
    }

    public function display(Event $event)
    {
        global $ACT, $INFO;
        // This runs after the shared XHTML cache, separately for each reader.
        foreach (['timer slug', 'Checkout link'] as $field) {
            $event->data = str_replace(
                "<!--plandalf:missing $field-->",
                !empty($INFO['writable']) ? "Hidden until you add a valid $field." : '',
                $event->data
            );
        }
        $host = $this->getConf('host');
        $used = preg_match('/<(button|div) [^>]*data-plandalf-(present|mount|promo)="/', $event->data);
        if (
            $ACT !== 'show' || !Markup::host($host) || str_contains($event->data, '/js/plandalf-sdk.js')
            || (!$this->getConf('every') && !$used)
        ) {
            return;
        }
        $nonce = getenv('NONCE');
        $event->data .= '<script async' . ($nonce ? ' nonce="' . hsc($nonce) . '"' : '')
            . ' src="https://' . hsc($host) . '/js/plandalf-sdk.js"></script>';
    }
}
