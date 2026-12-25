<?php

namespace App\Support\Seo;

use App\Models\Photo;

/**
 * What search engines and shared links show about a page. Without a photo they get the home cover.
 */
final readonly class PageMeta
{
    /**
     * @param  list<array<string, mixed>>  $schema  The page described in schema.org terms.
     */
    public function __construct(
        public string $title,
        public ?string $description = null,
        public ?Photo $image = null,
        public string $type = 'website',
        public string $language = 'en',
        public array $schema = [],
    ) {}

    /**
     * Safe inside a script tag. Encoded here because Blade would read the context key as its own directive.
     */
    public function schemaJson(): string
    {
        return json_encode(
            ['@context' => 'https://schema.org', '@graph' => $this->schema],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR,
        );
    }
}
