<?php

use App\Models\Category;
use App\Models\CategoryImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertModelMissing;
use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

it('opens the category list, create and edit pages', function () {
    signIn();
    $category = Category::factory()->create();

    get(route('categories.index'))->assertSuccessful()->assertSee($category->name);
    get(route('categories.create'))->assertSuccessful();
    get(route('categories.edit', $category))->assertSuccessful()->assertSee($category->name);
});

it('creates a category with a 600 by 600 cover', function () {
    Storage::fake('public');
    signIn();
    $cover = uploadTemporarily(UploadedFile::fake()->image('cover.jpg', 1920, 1080));

    $response = post(route('categories.store'), [
        'category-name' => 'Test Category',
        'description-textarea' => 'This is a test description for category',
        'single-image' => $cover,
    ]);

    $response->assertRedirect('/admin/test-category/bildes')->assertSessionHas('success', 'Kategorija pievienota!');
    assertDatabaseHas('categories', [
        'name' => 'Test Category',
        'category_slug' => 'test-category',
        'description' => 'This is a test description for category',
        'cover_photo_url' => basename($cover),
    ]);
    $path = 'uploads/test-category/'.basename($cover);
    Storage::disk('public')->assertExists($path);
    expect(array_slice(getimagesize(Storage::disk('public')->path($path)), 0, 2))->toBe([600, 600]);
});

it('requires a name and a cover for a new category', function () {
    signIn();

    $response = post(route('categories.store'), ['category-name' => '', 'single-image' => '']);

    $response->assertSessionHasErrors([
        'category-name' => 'Nav norādīts kategorijas nosaukums.',
        'single-image' => 'Nav pievienota kategorijas titulbilde.',
    ]);
});

it('keeps the photos when a category is renamed', function () {
    Storage::fake('public');
    signIn();
    $category = Category::factory()->create(['category_slug' => 'old-name', 'cover_photo_url' => 'cover.jpg']);
    Storage::disk('public')->put('uploads/old-name/cover.jpg', 'cover');
    Storage::disk('public')->put('uploads/old-name/photo.jpg', 'photo');

    $response = patch(route('categories.update'), [
        'category-id' => $category->id,
        'category-name' => 'New Name',
        'description-textarea' => 'New text',
    ]);

    $response->assertRedirect('/admin/kategorijas')->assertSessionHas('success', 'Kategorija atjaunota!');
    expect($category->refresh())
        ->name->toBe('New Name')
        ->category_slug->toBe('new-name')
        ->description->toBe('New text')
        ->cover_photo_url->toBe('cover.jpg');
    Storage::disk('public')->assertExists(['uploads/new-name/cover.jpg', 'uploads/new-name/photo.jpg']);
});

it('replaces the cover of a category', function () {
    Storage::fake('public');
    signIn();
    $category = Category::factory()->create(['name' => 'Spring', 'category_slug' => 'spring', 'cover_photo_url' => 'old.jpg']);
    Storage::disk('public')->put('uploads/spring/old.jpg', 'old cover');
    $cover = uploadTemporarily(UploadedFile::fake()->image('new.jpg', 800, 800));

    patch(route('categories.update'), [
        'category-id' => $category->id,
        'category-name' => 'Spring',
        'single-image' => $cover,
    ])->assertSessionHas('success', 'Kategorija atjaunota!');

    expect($category->refresh()->cover_photo_url)->toBe(basename($cover));
    Storage::disk('public')->assertExists('uploads/spring/'.basename($cover));
    Storage::disk('public')->assertMissing('uploads/spring/old.jpg');
});

it('crops the cover to an upright square', function () {
    Storage::fake('public');
    signIn();
    $category = Category::factory()->create(['name' => 'Spring', 'category_slug' => 'spring']);
    $cover = uploadTemporarily(cameraPhoto());

    patch(route('categories.update'), ['category-id' => $category->id, 'category-name' => 'Spring', 'single-image' => $cover]);

    $square = imagecreatefromstring(Storage::disk('public')->get('uploads/spring/'.basename($cover)));
    expect([imagesx($square), imagesy($square)])->toBe([600, 600])
        ->and(imagecolorsforindex($square, imagecolorat($square, 300, 50)))->red->toBeGreaterThan(150)->blue->toBeLessThan(100)
        ->and(imagecolorsforindex($square, imagecolorat($square, 300, 550)))->blue->toBeGreaterThan(150)->red->toBeLessThan(100);
});

it('deletes a category together with its photos', function () {
    Storage::fake('public');
    signIn();
    $category = Category::factory()->create(['category_slug' => 'spring']);
    $image = CategoryImage::factory()->for($category)->create(['image_name' => 'photo.jpg']);
    Storage::disk('public')->put('uploads/spring/photo.jpg', 'photo');

    $response = delete(route('categories.destroy', $category));

    $response->assertRedirect('/admin/kategorijas')->assertSessionHas('success', 'Kategorija un tās bildes izdzēstas!');
    assertModelMissing($category);
    assertModelMissing($image);
    Storage::disk('public')->assertMissing('uploads/spring/photo.jpg');
});
