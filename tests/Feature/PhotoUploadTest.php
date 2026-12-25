<?php

use App\Livewire\Admin\PhotoGrid;
use App\Livewire\Admin\SinglePhoto;
use App\Models\Series;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseEmpty;

dataset('files that are not photos', [
    'a script' => fn () => UploadedFile::fake()->createWithContent('photo.php', '<?php echo 1;'),
    'a script named as a photo' => fn () => UploadedFile::fake()->createWithContent('photo.jpg', '<?php echo 1;'),
    'a drawing that can carry scripts' => fn () => UploadedFile::fake()->createWithContent('photo.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>'),
]);

it('does not accept a file that is not a photo among photos', function (UploadedFile $file) {
    fakePhotoDisks();
    signIn();

    Livewire::test(PhotoGrid::class, ['owner' => Series::factory()->create()])
        ->set('uploads', [$file])
        ->assertSee("{$file->getClientOriginalName()}: ");

    assertDatabaseEmpty('media');
})->with('files that are not photos');

it('does not accept a file that is not a photo as a cover', function (UploadedFile $file) {
    fakePhotoDisks();
    signIn();

    Livewire::test(SinglePhoto::class, ['owner' => Series::factory()->create()])
        ->set('upload', $file)
        ->assertHasErrors('upload');

    assertDatabaseEmpty('media');
})->with('files that are not photos');

it('names the file it could not add and adds the rest', function () {
    fakePhotoDisks();
    signIn();

    Livewire::test(PhotoGrid::class, ['owner' => Series::factory()->create()])
        ->call('startAdding')
        ->set('uploads', [UploadedFile::fake()->create('notes.pdf', 10)])
        ->set('uploads', [UploadedFile::fake()->image('photo.jpg', 800, 600)])
        ->assertSee('notes.pdf')
        ->call('startAdding')
        ->assertDontSee('notes.pdf');

    assertDatabaseCount('media', 1);
});

it('leaves no temporary copy behind', function () {
    fakePhotoDisks();
    signIn();

    Livewire::test(PhotoGrid::class, ['owner' => Series::factory()->create()])
        ->set('uploads', [UploadedFile::fake()->image('photo.jpg', 800, 600)]);

    $leftovers = array_filter(Storage::disk('tmp-for-tests')->allFiles(), fn (string $file) => ! str_ends_with($file, '.json'));
    expect($leftovers)->toBeEmpty();
});
