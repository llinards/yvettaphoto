<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Tidies the texts of the old site's editor for import:legacy. The words stay exactly the same.
 */
final class LegacyText
{
    /**
     * Turns non-breaking spaces into normal ones, so lines wrap where they should, and drops empty paragraphs.
     */
    public static function tidy(?string $html): ?string
    {
        $text = Str::of((string) $html)
            ->replace(['&nbsp;', "\u{A0}"], ' ')
            ->replaceMatches('/ {2,}/', ' ')
            ->replaceMatches('~<p>\s+~', '<p>')
            ->replaceMatches('~\s+</p>~', '</p>')
            ->replace('<p></p>', '')
            ->trim()
            ->value();

        return $text === '' ? null : $text;
    }

    /**
     * Bilingual series mark where the Latvian text starts with a paragraph that only says "LV".
     *
     * @return array{?string, ?string}
     */
    public static function splitText(?string $html): array
    {
        [$english, $latvian] = array_pad(explode('<p>LV</p>', (string) self::tidy($html), 2), 2, null);

        return [self::tidy($english), self::tidy($latvian)];
    }

    /**
     * Bilingual titles are written as "English / Latviski".
     *
     * @return array{string, ?string}
     */
    public static function splitTitle(string $title): array
    {
        [$english, $latvian] = array_pad(explode(' / ', $title, 2), 2, null);

        return [$english, $latvian];
    }
}
