<?php

namespace App\Enums;

/**
 * The short words that the pages are built with. The admin can replace each one, an emptied one falls back to its default.
 */
enum SiteText: string
{
    case Profession = 'profession';
    case NewSeries = 'new_series';
    case AllSeries = 'all_series';
    case LatestNews = 'latest_news';
    case NextSeries = 'next_series';
    case ReadMore = 'read_more';
    case MoreNews = 'more_news';
    case ContactOr = 'contact_or';
    case ContactName = 'contact_name';
    case ContactEmail = 'contact_email';
    case ContactMessage = 'contact_message';
    case ContactSend = 'contact_send';
    case ContactThanks = 'contact_thanks';
    case NotFoundTitle = 'not_found_title';
    case NotFoundText = 'not_found_text';

    public function default(): string
    {
        return match ($this) {
            self::Profession => 'Latvian fine art photographer',
            self::NewSeries => 'New series',
            self::AllSeries => 'See all series',
            self::LatestNews => 'Latest news',
            self::NextSeries => 'Next series',
            self::ReadMore => 'Read more',
            self::MoreNews => 'More news',
            self::ContactOr => 'or',
            self::ContactName => 'Name',
            self::ContactEmail => 'Email',
            self::ContactMessage => 'Message',
            self::ContactSend => 'Send',
            self::ContactThanks => 'Thank you! Your message has been sent.',
            self::NotFoundTitle => 'Page not found',
            self::NotFoundText => 'The page may have moved, or the address has a typing mistake.',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Profession => 'Google virsraksts aiz vārda',
            self::NewSeries => 'Virsraksts virs jaunākajām sērijām',
            self::AllSeries => 'Saite uz visām sērijām',
            self::LatestNews => 'Virsraksts virs jaunākās ziņas',
            self::NextSeries => 'Norāde uz nākamo sēriju sērijas lapas beigās',
            self::ReadMore => 'Saite uz visu ziņu',
            self::MoreNews => 'Virsraksts virs citām ziņām ziņas lapas beigās',
            self::ContactOr => 'Vārds starp e-pasta adresi un formu',
            self::ContactName => 'Vārda lauks',
            self::ContactEmail => 'E-pasta lauks',
            self::ContactMessage => 'Ziņas lauks',
            self::ContactSend => 'Poga',
            self::ContactThanks => 'Paldies pēc nosūtīšanas',
            self::NotFoundTitle => 'Virsraksts',
            self::NotFoundText => 'Teksts',
        };
    }
}
