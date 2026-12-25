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

it('opens the photos of a category', function () {
    signIn();
    $image = CategoryImage::factory()->create(['image_name' => 'photo.jpg']);

    get(route('category.images.index', $image->category))->assertSuccessful()->assertSee('photo.jpg');
});

it('adds several photos to a category', function () {
    Storage::fake('public');
    signIn();
    $category = Category::factory()->create(['category_slug' => 'spring']);
    $photos = [
        uploadTemporarily(UploadedFile::fake()->image('one.jpg', 1200, 800), 'multiple-images'),
        uploadTemporarily(UploadedFile::fake()->image('two.jpg', 800, 1200), 'multiple-images'),
    ];

    $response = post(route('category.images.store'), ['category-id' => $category->id, 'multiple-images' => $photos]);

    $response->assertSessionHas('success', 'Pievienots!');
    foreach ($photos as $photo) {
        assertDatabaseHas('category_images', ['category_id' => $category->id, 'image_name' => basename($photo), 'camera_model' => 'N/A']);
        Storage::disk('public')->assertExists('uploads/spring/'.basename($photo));
    }
});

it('reads the camera details from a photo', function () {
    Storage::fake('public');
    signIn();
    $category = Category::factory()->create();
    $photo = uploadTemporarily(cameraPhoto(), 'multiple-images');

    post(route('category.images.store'), ['category-id' => $category->id, 'multiple-images' => [$photo]]);

    assertDatabaseHas('category_images', [
        'category_id' => $category->id,
        'camera_make' => 'Canon',
        'camera_model' => 'Canon EOS R5',
        'iso' => 400,
        'f_number' => '28/10',
        'exposure_time' => '1/250',
    ]);
});

it('requires a category and photos', function () {
    signIn();

    post(route('category.images.store'))->assertSessionHasErrors([
        'category-id' => 'Nav izvēlēta kategorija!',
        'multiple-images' => 'Nav izvēlētas bildes!',
    ]);
});

it('updates the title and alt text of a photo', function () {
    signIn();
    $image = CategoryImage::factory()->create();

    $response = patch(route('category.images.update', $image), [
        'id' => $image->id,
        'image-title' => 'Thaw',
        'image-alt-attribute' => 'A birch at dawn',
    ]);

    $response->assertSessionHas('success', 'Atjaunots!');
    expect($image->refresh())->title->toBe('Thaw')->alt_attribute->toBe('A birch at dawn');
});

it('deletes one photo and keeps the others', function () {
    Storage::fake('public');
    signIn();
    $category = Category::factory()->create(['category_slug' => 'spring']);
    $image = CategoryImage::factory()->for($category)->create(['image_name' => 'remove.jpg']);
    Storage::disk('public')->put('uploads/spring/remove.jpg', 'photo');
    Storage::disk('public')->put('uploads/spring/keep.jpg', 'photo');

    $response = delete(route('category.images.destroy', $image));

    $response->assertSessionHas('success', 'Bilde izdzēsta!');
    assertModelMissing($image);
    Storage::disk('public')->assertMissing('uploads/spring/remove.jpg');
    Storage::disk('public')->assertExists('uploads/spring/keep.jpg');
});
