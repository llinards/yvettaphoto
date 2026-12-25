<?php

namespace App\Livewire\Admin\Concerns;

/**
 * An emptied field is stored as null, so "no text" always looks the same in the database.
 */
trait CleansInput
{
    protected function textOrNull(?string $text): ?string
    {
        $text = trim((string) $text);

        return $text === '' ? null : $text;
    }

    /**
     * An emptied editor still sends its paragraph tags.
     */
    protected function htmlOrNull(?string $html): ?string
    {
        return $this->textOrNull(strip_tags((string) $html)) === null ? null : trim((string) $html);
    }
}
