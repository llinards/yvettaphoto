<?php

namespace App\Console\Commands;

use App\Enums\SectionType;
use App\Models\Page;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Series;
use App\Models\Site;
use App\Support\LegacyText;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;

/**
 * Brings the content of the old site into the new tables. It can run again at any time: the old
 * site decides what exists and what the texts say, and everything only the new site stores
 * (alt texts, photo order, covers replaced there, pages other than the CV) stays as it is. Removed after the launch.
 */
#[Signature('import:legacy')]
#[Description('Import series, news and photos from the old tables and files')]
class ImportLegacyContent extends Command
{
    /** @var list<string> */
    private array $missing = [];

    /** @var list<string> */
    private array $seenKeys = [];

    /** @var list<string> */
    private array $usedPaths = [];

    private int $added = 0;

    public function handle(): int
    {
        if (! Schema::hasTable('categories') || DB::table('categories')->doesntExist()) {
            $this->components->error('The old tables are missing or empty, so nothing was changed.');

            return self::FAILURE;
        }

        [$this->missing, $this->seenKeys, $this->usedPaths, $this->added] = [[], [], [], 0];

        $this->callSilent('db:seed', ['--class' => SiteContentSeeder::class, '--force' => true]);
        $this->importSeries();
        $this->importPosts();
        $this->importCv();
        $this->importPhoto(Site::current(), 'cover', 'site:cover', 'uploads/cover_photos/home-bg.jpg', firstTime: ['focus_x' => 78]);
        $removed = $this->removeWhatTheOldSiteNoLongerHas();

        return $this->report($removed);
    }

    private function importSeries(): void
    {
        $photos = DB::table('category_images')->orderBy('id')->get()->groupBy('category_id');

        foreach (DB::table('categories')->orderBy('created_at')->orderBy('id')->get() as $old) {
            $series = Series::firstWhere('legacy_id', $old->id) ?? (new Series)->forceFill(['legacy_id' => $old->id]);
            [$title, $latvianTitle] = LegacyText::splitTitle($old->name);
            [$description, $latvianDescription] = LegacyText::splitText($old->description);
            $series->forceFill([
                'title' => $title,
                'title_lv' => $latvianTitle,
                'slug' => $old->category_slug,
                'description' => $description,
                'description_lv' => $latvianDescription,
                'created_at' => $old->created_at,
            ])->save();

            $folder = "uploads/{$old->category_slug}";
            $this->importPhoto($series, 'cover', "categories:{$old->id}", "{$folder}/{$old->cover_photo_url}");

            foreach ($photos->get($old->id, []) as $photo) {
                $this->importPhoto($series, 'photos', "category_images:{$photo->id}", "{$folder}/{$photo->image_name}", [
                    'title' => $photo->title,
                    'alt' => $photo->alt_attribute,
                ]);
            }
        }
    }

    private function importPosts(): void
    {
        $photos = DB::table('news_images')->orderBy('id')->get()->groupBy('news_id');

        foreach (DB::table('news')->orderBy('id')->get() as $old) {
            $post = Post::firstWhere('legacy_id', $old->id) ?? (new Post)->forceFill(['legacy_id' => $old->id]);
            $post->forceFill([
                'title' => $old->title,
                'body' => LegacyText::repairLinks(LegacyText::tidy($old->description) ?? ''),
                'published_at' => $old->created_at,
            ])->save();

            foreach ($photos->get($old->id, []) as $photo) {
                $this->importPhoto($post, 'photos', "news_images:{$photo->id}", "uploads/news/{$photo->image_location}");
            }
        }
    }

    private function importCv(): void
    {
        $content = DB::table('cvs')->value('content');

        if (filled($content)) {
            Page::firstWhere('slug', 'cv')?->sections()->updateOrCreate(['type' => SectionType::Text], ['body' => LegacyText::tidyCv($content)]);
        }
    }

    /**
     * @param  Series|Post|Site  $owner
     * @param  array<string, string|null>  $texts
     * @param  array<string, int>  $firstTime  Set when the photo is added, never on a later import.
     */
    private function importPhoto(HasMedia $owner, string $collection, string $key, string $path, array $texts = [], array $firstTime = []): void
    {
        $this->seenKeys[] = $key;
        $this->usedPaths[] = $path;

        if (! $this->files()->exists($path)) {
            $this->missing[] = $path;

            return;
        }

        $texts = array_filter($texts, filled(...));
        $photo = Photo::firstWhere('legacy_key', $key);

        if ($photo !== null && $photo->size === $this->files()->size($path)) {
            $photo->update(['legacy_path' => $path, ...$texts]);

            return;
        }

        if ($photo === null && $collection === 'cover' && $owner->cover()->whereNull('legacy_key')->exists()) {
            return;
        }

        $photo?->delete();
        $owner->addPhoto($this->copyToTemporaryFile($path), $collection, ['legacy_key' => $key, 'legacy_path' => $path, ...$texts, ...$firstTime]);
        $this->added++;
    }

    private function copyToTemporaryFile(string $path): string
    {
        $copy = sys_get_temp_dir().'/'.Str::uuid().'.'.pathinfo($path, PATHINFO_EXTENSION);
        file_put_contents($copy, $this->files()->readStream($path));

        return $copy;
    }

    private function removeWhatTheOldSiteNoLongerHas(): int
    {
        /** @var Collection<int, Photo|Post|Series> $gone */
        $gone = collect()
            ->concat(Photo::whereNotNull('legacy_key')->whereNotIn('legacy_key', $this->seenKeys)->get())
            ->concat(Series::whereNotNull('legacy_id')->whereNotIn('legacy_id', DB::table('categories')->select('id'))->get())
            ->concat(Post::whereNotNull('legacy_id')->whereNotIn('legacy_id', DB::table('news')->select('id'))->get());

        $gone->each->delete();

        return $gone->count();
    }

    private function report(int $removed): int
    {
        $imported = fn (string $table): int => Photo::where('legacy_key', 'like', "{$table}:%")->count();

        $this->table(['', 'Old site', 'New site'], [
            ['Series', DB::table('categories')->count(), Series::whereNotNull('legacy_id')->count()],
            ['Series covers', DB::table('categories')->count(), $imported('categories')],
            ['Series photos', DB::table('category_images')->count(), $imported('category_images')],
            ['News', DB::table('news')->count(), Post::whereNotNull('legacy_id')->count()],
            ['News photos', DB::table('news_images')->count(), $imported('news_images')],
            ['Home cover', 1, $imported('site')],
        ]);

        $unused = array_filter(
            array_diff($this->files()->allFiles('uploads'), $this->usedPaths),
            fn (string $path): bool => ! str_starts_with(basename($path), '.'),
        );

        $this->components->info("{$this->added} photos added, {$removed} items removed, ".count($unused).' old files are not used anywhere.');

        foreach ($this->missing as $path) {
            $this->components->error("Missing file: {$path}");
        }

        return $this->missing === [] ? self::SUCCESS : self::FAILURE;
    }

    private function files(): Filesystem
    {
        return Storage::disk('legacy');
    }
}
