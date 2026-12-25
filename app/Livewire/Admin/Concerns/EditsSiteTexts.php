<?php

namespace App\Livewire\Admin\Concerns;

use App\Enums\SiteText;
use App\Models\Site;

/**
 * Fields for the site's short words. A word that is empty or the same as its default is not stored.
 */
trait EditsSiteTexts
{
    /** @var array<string, string|null> */
    public array $siteTexts = [];

    /**
     * @return list<SiteText>
     */
    abstract protected function editableSiteTexts(): array;

    public function mountEditsSiteTexts(): void
    {
        foreach ($this->editableSiteTexts() as $text) {
            $this->siteTexts[$text->value] = Site::current()->text($text);
        }
    }

    protected function saveSiteTexts(): void
    {
        $texts = Site::current()->texts ?? [];

        foreach ($this->editableSiteTexts() as $text) {
            $word = trim((string) ($this->siteTexts[$text->value] ?? ''));
            $this->siteTexts[$text->value] = $word === '' ? $text->default() : $word;
            $texts[$text->value] = $this->siteTexts[$text->value];

            if ($texts[$text->value] === $text->default()) {
                unset($texts[$text->value]);
            }
        }

        Site::current()->update(['texts' => $texts]);
    }

    /**
     * @return array<string, list<string>>
     */
    protected function siteTextRules(): array
    {
        return ['siteTexts.*' => ['nullable', 'string', 'max:255']];
    }
}
