<?php

namespace App;

use Highlight\Highlighter;
use Illuminate\Support\Str;

class Readme
{
    public static function render(object $p): string
    {
        $html = Str::markdown($p->readme ?: 'Not available', ['html_input' => 'strip', 'allow_unsafe_links' => false, 'max_nesting_level' => 30]);
        $doc = new \DOMDocument;
        $doc->loadHTML('<meta charset="utf-8"><body>'.$html.'</body>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $used = [];
        foreach ((new \DOMXPath($doc))->query('//h1|//h2|//h3') as $el) {
            $base = Str::slug($el->textContent) ?: 'section';
            $key = $base;
            $i = 1;
            while (isset($used[$key])) {
                $key = $base.'-'.$i++;
            }
            $used[$key] = true;
            $el->setAttribute('id', $key);
        }
        foreach (['a' => 'href', 'img' => 'src'] as $tag => $attr) {
            foreach ($doc->getElementsByTagName($tag) as $node) {
                $target = trim($node->getAttribute($attr));
                if (str_starts_with($target, '#') || preg_match('~^https://~i', $target)) {
                    continue;
                }
                if (! $target || preg_match('~^[/\\\\]|:~', $target)) {
                    $node->removeAttribute($attr);

                    continue;
                }
                $node->setAttribute($attr, $p->repo.($tag === 'img' ? '/raw/HEAD/' : '/blob/HEAD/').$target);
            }
        }
        $highlighter = new Highlighter;
        foreach ($doc->getElementsByTagName('code') as $code) {
            $lang = str_replace('language-', '', $code->getAttribute('class'));
            if (! in_array($lang, ['php', 'json', 'bash', 'sql', 'javascript']) || strlen($code->textContent) > 20000) {
                continue;
            }
            $frag = $doc->createDocumentFragment();
            if ($frag->appendXML($highlighter->highlight($lang, $code->textContent)->value)) {
                $code->textContent = '';
                $code->appendChild($frag);
            }
        }
        $out = '';
        foreach ($doc->getElementsByTagName('body')->item(0)->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }

        return $out;
    }
}
