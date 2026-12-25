<?php

namespace App\Support;

/**
 * Keeps email addresses out of the page source, where address collectors look for them. site.js puts them back for visitors.
 */
final class HiddenEmail
{
    public static function in(string $html): string
    {
        $html = (string) preg_replace_callback(
            '~href="mailto:([^"]+)"~i',
            fn (array $link): string => 'data-mailto="'.base64_encode(html_entity_decode($link[1])).'"',
            $html,
        );

        return (string) preg_replace_callback(
            '~<[^>]*>(*SKIP)(*FAIL)|[\w.+-]+@[\w-]+(?:\.[\w-]+)+~u',
            fn (array $address): string => '<span data-email="'.base64_encode($address[0]).'">'.str_replace('@', ' [at] ', $address[0]).'</span>',
            $html,
        );
    }
}
