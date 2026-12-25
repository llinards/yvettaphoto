<?php

use App\Models\Series;
use Illuminate\Support\Facades\Storage;

/**
 * Chooses files in the upload area of the open page. The names decide what they are: photos, or text files.
 */
function chooseFiles(mixed $page, string ...$names): void
{
    $files = json_encode($names, JSON_THROW_ON_ERROR);

    $page->script(<<<JS
        async () => {
            const canvas = Object.assign(document.createElement('canvas'), { width: 600, height: 400 });
            canvas.getContext('2d').fillRect(0, 0, 300, 400);
            const photo = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg'));

            document.querySelector('ui-file-upload').files = {$files}.map((name) =>
                name.endsWith('.jpg') ? new File([photo], name, { type: 'image/jpeg' }) : new File(['x'.repeat(100000)], name, { type: 'text/plain' }));
        }
    JS);
}

it('adds the chosen photos one after another and names the files it could not add', function () {
    Storage::fake('tmp-for-tests'); // Livewire keeps uploads here during tests.
    config(['livewire.temporary_file_upload.rules' => ['required', 'file', 'max:50']]); // Kilobytes, so the text files are refused while they are sent.
    $series = Series::factory()->create();
    signIn();

    $page = visit(route('admin.series.edit', $series));
    chooseFiles($page, 'first.jpg', 'too-large.txt', 'second.jpg', 'third.jpg');

    $page->assertSee('Pievienoto bilžu skaits: 3')
        ->assertSee('too-large.txt')
        ->assertCount('[wire\:sort\:item]', 3)
        ->assertAttributeMissing('[data-flux-file-upload]', 'disabled')
        ->assertNoJavaScriptErrors();

    expect($series->photos()->pluck('file_name')->all())->toHaveCount(3);
});
