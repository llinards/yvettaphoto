<?php

namespace App\Enums;

enum SectionType: string
{
    case Text = 'text';
    case Image = 'image';
    case ReadMore = 'read-more';

    public function label(): string
    {
        return match ($this) {
            self::Text => 'Teksts',
            self::Image => 'Attēls',
            self::ReadMore => 'Izvēršams teksts',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Text => 'bars-3-bottom-left',
            self::Image => 'photo',
            self::ReadMore => 'chevron-down',
        };
    }

    public function hasText(): bool
    {
        return $this !== self::Image;
    }

    public function hasPhoto(): bool
    {
        return $this !== self::Text;
    }
}
