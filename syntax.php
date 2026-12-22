<?php

use dokuwiki\Extension\SyntaxPlugin;
use dokuwiki\plugin\plandalf\Markup;

class syntax_plugin_plandalf extends SyntaxPlugin
{
    public function getType()
    {
        return 'substition';
    }

    public function getPType()
    {
        return 'block';
    }

    public function getSort()
    {
        return 155;
    }

    public function connectTo($mode)
    {
        $this->Lexer->addSpecialPattern('\{\{plandalf>[^}\r\n]*\}\}', $mode, 'plugin_plandalf');
    }

    public function handle($match, $state, $pos, Doku_Handler $handler)
    {
        return Markup::parse($match);
    }

    public function render($format, Doku_Renderer $renderer, $data)
    {
        if ($format !== 'xhtml') {
            return false;
        }
        [$kind, $args] = $data;
        $html = Markup::render($kind, $args, $this->getConf('mode'));
        $field = $kind === 'timer' ? 'timer slug' : 'Checkout link';
        $renderer->doc .= $html ?: "<!--plandalf:missing $field-->";
        return true;
    }
}
