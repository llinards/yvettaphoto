<?php

use App\Models\Page;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Series;
use App\Models\Site;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\artisan;
use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseEmpty;

/**
 * One old series with a cover and two photos, one news item with a photo, and the home cover.
 */
function oldSite(): void
{
    fakePhotoDisks();
    Storage::fake('legacy');

    DB::table('categories')->insert(['id' => 7, 'name' => 'Spring', 'category_slug' => 'spring', 'description' => '<p>Light</p>', 'cover_photo_url' => 'cover.jpg', 'created_at' => '2022-04-19 10:00:00']);
    DB::table('category_images')->insert([
        ['id' => 1, 'category_id' => 7, 'image_name' => 'first.jpg', 'title' => 'Thaw', 'alt_attribute' => 'A birch'],
        ['id' => 2, 'category_id' => 7, 'image_name' => 'second.jpg', 'title' => null, 'alt_attribute' => null],
    ]);
    DB::table('news')->insert(['id' => 3, 'title' => 'Exhibition', 'description' => '<p>Open</p>', 'created_at' => '2023-05-01 12:00:00']);
    DB::table('news_images')->insert(['id' => 4, 'news_id' => 3, 'image_location' => 'hall.jpg']);

    foreach (['spring/cover', 'spring/first', 'spring/second', 'news/hall', 'cover_photos/home-bg'] as $index => $name) {
        Storage::disk('legacy')->put("uploads/{$name}.jpg", UploadedFile::fake()->image('photo.jpg', 100 + $index, 100)->getContent());
    }
}

it('imports series, news, photos and the home cover', function () {
    oldSite();

    artisan('import:legacy')->assertSuccessful();

    $series = Series::sole();
    expect($series)->title->toBe('Spring')->slug->toBe('spring')->description->toBe('<p>Light</p>');
    expect($series->cover)->legacy_path->toBe('uploads/spring/cover.jpg')->isReady()->toBeTrue();
    expect($series->photos->map->only('legacy_path', 'title', 'alt')->all())->toBe([
        ['legacy_path' => 'uploads/spring/first.jpg', 'title' => 'Thaw', 'alt' => 'A birch'],
        ['legacy_path' => 'uploads/spring/second.jpg', 'title' => null, 'alt' => null],
    ]);
    expect(Post::sole())
        ->title->toBe('Exhibition')
        ->body->toBe('<p>Open</p>')
        ->published_at->toDateTimeString()->toBe('2023-05-01 12:00:00')
        ->photos->toHaveCount(1);
    expect(Site::current()->cover->legacy_path)->toBe('uploads/cover_photos/home-bg.jpg');
    expect(Storage::disk('legacy')->allFiles())->toHaveCount(5);
});

it('separates English from Latvian', function () {
    oldSite();
    DB::table('categories')->update(['name' => 'Spring / Pavasaris', 'description' => '<p>EN</p><p>Light</p><p>LV</p><p>Gaisma</p>']);

    artisan('import:legacy')->assertSuccessful();

    expect(Series::sole())
        ->title->toBe('Spring')
        ->title_lv->toBe('Pavasaris')
        ->description->toContain('Light')->not->toContain('Gaisma')
        ->description_lv->toBe('<p>Gaisma</p>');
});

it('moves the CV to its page and turns lines indented with spaces into lists by year', function () {
    oldSite();
    DB::table('cvs')->insert(['content' => '<p><strong>Exhibitions</strong></p><p>2025 Shades of Red</p><p>&nbsp; &nbsp; &nbsp;Shades of Blue 2025 Juried&nbsp;</p><p>2024&nbsp;Praxis</p><p><strong>Book</strong></p><p>2022 Tree</p><p>2022 Colors</p>']);

    artisan('import:legacy')->assertSuccessful();

    expect(Page::firstWhere('slug', 'cv')->sections()->sole()->body)->toBe(
        '<h2>Exhibitions</h2><p>2025</p><ul><li><p>Shades of Red</p></li><li><p>Shades of Blue 2025 Juried</p></li></ul><p>2024</p><ul><li><p>Praxis</p></li></ul>'
        .'<h2>Book</h2><p>2022 Tree</p><p>2022 Colors</p>'
    );
});

it('changes nothing when it runs again', function () {
    oldSite();
    artisan('import:legacy')->assertSuccessful();
    $photos = Photo::pluck('uuid', 'id')->all();

    artisan('import:legacy')->assertSuccessful();

    expect(Photo::pluck('uuid', 'id')->all())->toBe($photos);
    assertDatabaseCount('series', 1);
    assertDatabaseCount('posts', 1);
});

it('follows later changes on the old site', function () {
    oldSite();
    artisan('import:legacy')->assertSuccessful();
    DB::table('categories')->update(['name' => 'Early spring', 'category_slug' => 'early-spring']);
    Storage::disk('legacy')->move('uploads/spring', 'uploads/early-spring');
    DB::table('category_images')->where('id', 1)->delete();
    DB::table('category_images')->insert(['id' => 9, 'category_id' => 7, 'image_name' => 'third.jpg']);
    Storage::disk('legacy')->put('uploads/early-spring/third.jpg', UploadedFile::fake()->image('photo.jpg', 130, 100)->getContent());
    DB::table('news')->delete();

    artisan('import:legacy')->assertSuccessful();

    $series = Series::sole();
    expect($series)->title->toBe('Early spring')->slug->toBe('early-spring');
    expect($series->photos->pluck('legacy_path')->all())->toBe(['uploads/early-spring/second.jpg', 'uploads/early-spring/third.jpg']);
    assertDatabaseEmpty('posts');
});

it('keeps what was only entered on the new site', function () {
    oldSite();
    artisan('import:legacy')->assertSuccessful();
    $photo = Photo::firstWhere('legacy_key', 'category_images:2');
    $photo->update(['alt' => 'Meltwater', 'order_column' => 1]);
    $newSeries = Series::factory()->create();
    $newCover = Site::current()->addPhoto(Storage::disk('local')->path((string) UploadedFile::fake()->image('photo.jpg', 300, 200)->store('uploads', 'local')), 'cover');

    artisan('import:legacy')->assertSuccessful();

    expect($photo->refresh())->alt->toBe('Meltwater')->order_column->toBe(1);
    expect($newSeries->refresh()->exists)->toBeTrue();
    expect(Site::current()->cover->id)->toBe($newCover->id);
});

it('names missing files, imports the rest and fails', function () {
    oldSite();
    Storage::disk('legacy')->delete('uploads/spring/second.jpg');

    artisan('import:legacy')->expectsOutputToContain('uploads/spring/second.jpg')->assertFailed();

    expect(Photo::whereNotNull('legacy_path')->count())->toBe(4);
});

it('changes nothing when the old tables are empty', function () {
    $series = Series::factory()->create();
    $series->forceFill(['legacy_id' => 7])->save();

    artisan('import:legacy')->assertFailed();

    expect($series->refresh()->exists)->toBeTrue();
});
