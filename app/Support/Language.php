<?php

namespace App\Support;

/**
 * Tells Latvian from English, so browsers, screen readers and Google read each text correctly.
 */
final class Language
{
    /**
     * Latvian if at least every sixth word has a letter that English does not use. A Latvian name in an English text stays below that.
     */
    public static function of(?string $text): string
    {
        $words = preg_split('/[^\p{L}]+/u', RichText::plain($text), flags: PREG_SPLIT_NO_EMPTY) ?: [];
        $latvian = preg_grep('/[āčēģīķļņšūž]/iu', $words) ?: [];

        return $words !== [] && count($latvian) / count($words) >= 1 / 6 ? 'lv' : 'en';
    }
}
