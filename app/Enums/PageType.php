<?php

namespace App\Enums;

/**
 * What a page shows. Every type except Content exists once and has its own fixed address.
 */
enum PageType: string
{
    case Home = 'home';
    case Portfolio = 'portfolio';
    case News = 'news';
    case Contact = 'contact';
    case Content = 'content';

    /**
     * Whether the page is made of sections that the admin arranges.
     */
    public function hasSections(): bool
    {
        return match ($this) {
            self::Contact, self::Content => true,
            default => false,
        };
    }
}
