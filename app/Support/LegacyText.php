<?php

namespace App\Support;

use Illuminate\Support\Collection;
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
     * Two news posts link to series pages that never existed under that address.
     */
    public static function repairLinks(string $html): string
    {
        return str_replace([
            'https://yvettaphoto.com/portfolio/the-familiar-obscured"',
            'https://yvettaphoto.com/portfolio/upside-down"',
        ], [
            '/portfolio/the-familiar-obscured-pazistamais-nezinams"',
            '/portfolio"',
        ], $html);
    }

    /**
     * The old CV lined entries of the same year up with spaces. Here they are a list under their year, and bold lines are headings.
     */
    public static function tidyCv(?string $html): ?string
    {
        preg_match_all('~<p>(.*?)</p>~s', (string) self::tidy($html), $matches);

        $isHeading = fn (string $line): bool => preg_match('~^<strong>.*</strong>$~s', $line) === 1;
        $hasYear = fn (string $line): bool => preg_match('~^\d{4} ~', $line) === 1;

        $cv = collect($matches[1])->chunkWhile(fn (string $line): bool => ! $isHeading($line))->map(function (Collection $chapter) use ($isHeading, $hasYear): string {
            [$headings, $entries] = $chapter->partition($isHeading);
            $heading = $headings->map(fn (string $line): string => '<h2>'.Str::between($line, '<strong>', '</strong>').'</h2>')->implode('');

            if ($entries->every($hasYear)) {
                return $heading.$entries->map(fn (string $line): string => "<p>{$line}</p>")->implode('');
            }

            return $heading.$entries->chunkWhile(fn (string $line): bool => ! $hasYear($line))->map(function (Collection $entries) use ($hasYear): string {
                $year = $hasYear($entries->first()) ? Str::before($entries->first(), ' ') : '';
                $items = $entries->map(fn (string $line): string => '<li><p>'.Str::chopStart($line, "{$year} ").'</p></li>')->implode('');

                return ($year === '' ? '' : "<p>{$year}</p>")."<ul>{$items}</ul>";
            })->implode('');
        })->implode('');

        return $cv === '' ? null : $cv;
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
