<?php

use App\Enums\CoverTone;
use App\Livewire\Admin\HomeEditor;
use App\Livewire\Admin\SinglePhoto;
use App\Models\Photo;
use App\Models\Site;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;

use function Pest\Laravel\get;

it('shows a new home cover to visitors right away', function () {
    fakePhotoDisks();
    signIn();

    Livewire::test(SinglePhoto::class, ['owner' => Site::current()])
        ->set('upload', UploadedFile::fake()->image('test.jpg', 2000, 1000))
        ->assertHasNoErrors();

    get('/')->assertSuccessful()->assertSee(Site::current()->cover->webUrl(), false);
});

it('keeps the chosen point of the cover inside the photo', function (int $x, int $y, string $focus) {
    signIn();
    $cover = Photo::factory()->cover()->for(Site::current(), 'model')->create();

    Livewire::test(SinglePhoto::class, ['owner' => Site::current()])->call('setFocus', $x, $y)->assertDispatched('toast-show', toast('Redzamā vieta saglabāta.'));

    expect($cover->refresh()->focus())->toBe($focus);
})->with([
    'inside' => [78, 40, '78% 40%'],
    'past the edges' => [-5, 105, '0% 100%'],
]);

it('saves the words on the cover and their tone', function () {
    signIn();

    Livewire::test(HomeEditor::class)
        ->set('name', 'Iveta Lazdiņa')
        ->set('intro', 'Fine art photographer')
        ->set('cover_tone', 'light')
        ->call('save')
        ->assertHasNoErrors();

    expect(Site::current())->name->toBe('Iveta Lazdiņa')->intro->toBe('Fine art photographer')->cover_tone->toBe(CoverTone::Light);
});

it('requires a name for the cover', function () {
    signIn();

    Livewire::test(HomeEditor::class)->set('name', '')->call('save')->assertHasErrors(['name' => 'required']);
});
