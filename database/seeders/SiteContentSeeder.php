<?php

namespace Database\Seeders;

use App\Enums\PageType;
use App\Enums\SectionType;
use App\Models\Page;
use App\Models\Section;
use App\Models\Site;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * The menu, pages and footer the site starts with, word for word as the old templates had them.
 * What already exists is never touched, so it can run again at any time.
 */
class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->fillEmptySettings();

        if (Page::query()->exists()) {
            return;
        }

        $this->page(PageType::Home, 'home', 'Home');
        $this->page(PageType::Portfolio, 'portfolio', 'Portfolio');
        $this->page(PageType::News, 'news', 'News');

        $purchase = $this->page(PageType::Content, 'purchase', 'Prints', 'Purchase');
        $this->section($purchase, SectionType::Image, photo: 'purchase');
        $this->section($purchase, SectionType::Text, 'purchase');

        $bio = $this->page(PageType::Content, 'bio', 'Bio');
        $this->section($bio, SectionType::Image, photo: 'bio', alt: 'Iveta Lazdina');
        $this->section($bio, SectionType::Text, 'bio');
        $this->section($bio, SectionType::ReadMore, 'bio-more', 'Read more', 'bio-more');

        $statement = $this->page(PageType::Content, 'artist-statement', 'The Artist Statement', 'Artist Statement');
        $this->section($statement, SectionType::Text, 'artist-statement');

        $this->page(PageType::Content, 'cv', 'CV');
        $this->page(PageType::Contact, 'contact-me', 'Contact Me');
    }

    private function fillEmptySettings(): void
    {
        $site = Site::current();

        $site->fill([
            'intro' => $site->intro ?? 'Latvian fine art photographer working between figuration and abstraction',
            'links' => $site->links ?? [
                ['label' => 'Instagram', 'url' => 'https://www.instagram.com/yvettaphoto/'],
                ['label' => 'Facebook', 'url' => 'https://www.facebook.com/iveta.lazdina.961'],
            ],
            'footer' => $site->footer ?? 'All images on this site © Iveta Lazdina. No images are within Public Domain. Images may not be copied, published, reproduced, projected, manipulated, used or altered in any way without written permission from Iveta Lazdina. The use of any photography as the basis of another photographic concept or illustration is a violation of copyright.',
        ])->save();
    }

    private function page(PageType $type, string $slug, string $title, ?string $menuTitle = null): Page
    {
        $page = (new Page)->forceFill(['type' => $type, 'slug' => $slug, 'title' => $title, 'menu_title' => $menuTitle]);
        $page->save();

        return $page;
    }

    private function section(Page $page, SectionType $type, ?string $text = null, ?string $label = null, ?string $photo = null, ?string $alt = null): void
    {
        $section = $page->sections()->create([
            'type' => $type,
            'label' => $label,
            'body' => $text ? $this->text("{$text}.en.html") : null,
            'body_lv' => $text ? $this->text("{$text}.lv.html") : null,
        ]);

        if ($photo !== null) {
            $this->addPhoto($section, $photo, $alt);
        }
    }

    private function text(string $file): ?string
    {
        $path = __DIR__."/content/{$file}";

        return is_file($path) ? trim((string) file_get_contents($path)) : null;
    }

    private function addPhoto(Section $section, string $name, ?string $alt): void
    {
        $copy = sys_get_temp_dir().'/'.Str::uuid().'.jpg';
        copy(__DIR__."/content/{$name}.jpg", $copy);

        $section->addPhoto($copy, 'cover', ['alt' => $alt]);
    }
}
