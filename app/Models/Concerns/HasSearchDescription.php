<?php

namespace App\Models\Concerns;

/**
 * The one or two sentences that Google shows. They come from the content, unless the admin wrote something else.
 */
trait HasSearchDescription
{
    public function searchDescription(): string
    {
        return $this->search_description ?? $this->automaticSearchDescription();
    }

    abstract public function automaticSearchDescription(): string;
}
