<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Works with the formatted texts from the admin's editor.
 */
final class RichText
{
    private const array OWN_HOSTS = ['yvettaphoto.com', 'www.yvettaphoto.com'];

    public static function plain(?string $html): string
    {
        $spaced = (string) preg_replace('~</(p|li|h\d|blockquote)>|<br\s*/?>~', ' ', (string) $html);

        return Str::squish(html_entity_decode(strip_tags($spaced)));
    }

    /**
     * The beginning of the text without its formatting, cut between words.
     */
    public static function excerpt(?string $html, int $length = 160): string
    {
        return Str::limit(self::plain($html), $length, '…', preserveWords: true);
    }

    /**
     * The text as visitors get it. Some texts have a Latvian and an English part, so each paragraph gets its own language.
     */
    public static function forPage(?string $html): string
    {
        return HiddenEmail::in((string) preg_replace_callback(
            '~<(p|li|h\d|blockquote)(\s[^>]*)?>(.*?)</\1>~s',
            fn (array $block): string => Language::of($block[3]) === 'lv'
                ? "<{$block[1]}{$block[2]} lang=\"lv\">{$block[3]}</{$block[1]}>"
                : $block[0],
            self::withLinks($html),
        ));
    }

    /**
     * Links to this site stay in the same tab and open without a reload, also when they were pasted with the
     * full address. Links to other sites open in a new tab.
     */
    private static function withLinks(?string $html): string
    {
        return (string) preg_replace_callback('~<a\s[^>]*?href="([^"]*)"[^>]*>~i', function (array $link): string {
            $address = html_entity_decode($link[1]);
            $host = parse_url($address, PHP_URL_HOST);

            if (is_string($host) && ! in_array(strtolower($host), [...self::OWN_HOSTS, request()->getHost()], true)) {
                return '<a href="'.e($address).'" target="_blank" rel="noopener">';
            }

            if (! is_string($host) && ! str_starts_with($address, '/')) {
                return '<a href="'.e($address).'">';
            }

            $path = is_string($host) ? '/'.ltrim(Str::after($address, $host), '/') : $address;

            return '<a href="'.e($path).'"'.(str_starts_with($path, '/storage/') ? '' : ' wire:navigate.hover').'>';
        }, (string) $html);
    }
}
