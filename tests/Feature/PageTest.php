<?php

use App\Enums\PageType;
use App\Livewire\Admin\PageEditor;
use App\Livewire\Admin\PageList;
use App\Livewire\Admin\SinglePhoto;
use App\Models\Page;
use App\Models\Photo;
use App\Models\Section;
use Database\Seeders\SiteContentSeeder;
use Livewire\Livewire;

use function Pest\Laravel\assertModelExists;
use function Pest\Laravel\assertModelMissing;
use function Pest\Laravel\get;
use function Pest\Laravel\seed;

it('shows the CV with its formatting', function () {
    $cv = Page::factory()->create(['title' => 'CV']);
    Section::factory()->for($cv)->create(['body' => '<p><strong>2026</strong> Imagined</p>']);

    get('/cv')->assertSuccessful()->assertSee('<p><strong>2026</strong> Imagined</p>', false);
});

it('saves the names and texts of a page', function () {
    signIn();
    $page = Page::factory()->create(['title' => 'Bio'])->refresh();
    $section = Section::factory()->for($page)->create();

    Livewire::test(PageEditor::class, ['page' => $page])
        ->set('title', 'About Iveta')
        ->set('menu_title', 'About')
        ->set("texts.{$section->id}.body", '<p>English</p>')
        ->set("texts.{$section->id}.body_lv", '<p>Latviski</p>')
        ->call('save')
        ->assertHasNoErrors();

    get('/bio')->assertSuccessful()->assertSee('About Iveta')->assertSee('<p>English</p>', false)->assertSee('<p>Latviski</p>', false);
    expect($page->refresh()->menuLabel())->toBe('About');
});

it('creates a page that visitors do not see yet', function () {
    signIn();

    Livewire::test(PageList::class)
        ->set('title', 'Exhibitions')
        ->call('create')
        ->assertRedirect(route('admin.pages.edit', 'exhibitions'));

    expect(Page::sole())->type->toBe(PageType::Content)->is_visible->toBeFalse();
});

it('does not give a new page an address that the site already uses', function (string $title, string $slug) {
    expect(Page::factory()->create(['title' => $title])->slug)->toBe($slug);
})->with([
    'admin' => ['Admin', 'admin-2'],
    'portfolio' => ['Portfolio', 'portfolio-2'],
]);

it('keeps a hidden page from visitors but lets the admin look at it', function () {
    Page::factory()->create(['title' => 'Workshops', 'is_visible' => false]);

    get('/workshops')->assertNotFound();
    get('/news')->assertDontSee('Workshops');

    signIn();
    get('/workshops')->assertSuccessful();
});

it('shows the menu in the order it was dragged to, without pages taken out of it', function () {
    signIn();
    [$first, $second, $third] = Page::factory()->count(3)->sequence(
        ['title' => 'Page one'],
        ['title' => 'Page two'],
        ['title' => 'Page three'],
    )->create();

    Livewire::test(PageList::class)
        ->call('sort', $third->id, 0)->assertDispatched('toast-show', toast('Secība saglabāta.'))
        ->call('toggleMenu', $second->id)->assertDispatched('toast-show', toast('Lapa izņemta no izvēlnes.'));

    get('/news')->assertSeeInOrder(['Page three', 'Page one'])->assertDontSee('Page two');
});

it('keeps typed text when a section is added, moved or deleted', function () {
    signIn();
    $page = Page::factory()->create()->refresh();
    [$first, $second] = Section::factory()->count(2)->for($page)->create();

    $editor = Livewire::test(PageEditor::class, ['page' => $page])
        ->set("texts.{$first->id}.body", '<p>Typed first</p>')
        ->call('addSection', 'read-more');
    expect($first->refresh()->body)->toBe('<p>Typed first</p>');
    expect($page->sections()->get()->last())->label->toBe('Read more')->position->toBe(3);

    $editor->set("texts.{$first->id}.body", '<p>Typed second</p>')->call('sort', $first->id, 2)->assertDispatched('toast-show', toast('Secība saglabāta.'));
    expect($page->sections()->get()->last())->id->toBe($first->id)->body->toBe('<p>Typed second</p>');

    $editor->set("texts.{$first->id}.body", '<p>Typed third</p>')->call('deleteSection', $second->id);
    expect($first->refresh()->body)->toBe('<p>Typed third</p>');
    assertModelMissing($second);
});

it('does not show visitors a hidden section', function () {
    signIn();
    $page = Page::factory()->create(['title' => 'Bio'])->refresh();
    $section = Section::factory()->for($page)->create(['body' => '<p>Not for now</p>']);

    Livewire::test(PageEditor::class, ['page' => $page])->set("texts.{$section->id}.is_visible", false)->call('save');

    get('/bio')->assertSuccessful()->assertDontSee('Not for now');
});

it('does not delete a section of another page', function () {
    signIn();
    $section = Section::factory()->create();

    Livewire::test(PageEditor::class, ['page' => Page::factory()->create()->refresh()])->call('deleteSection', $section->id)->assertNotFound();

    assertModelExists($section);
});

it('removes the photo of a section', function () {
    fakePhotoDisks();
    signIn();
    $photo = Photo::factory()->cover()->for(Section::factory(), 'model')->create();

    Livewire::test(SinglePhoto::class, ['owner' => $photo->model, 'canBeRemoved' => true])->call('remove');

    assertModelMissing($photo);
    assertModelExists($photo->model);
});

it('deletes a page with its sections and photos', function () {
    fakePhotoDisks();
    signIn();
    $photo = Photo::factory()->cover()->for(Section::factory(), 'model')->create();
    $page = $photo->model->page()->sole();

    Livewire::test(PageEditor::class, ['page' => $page])->call('delete')->assertRedirect(route('admin.pages.index'));

    assertModelMissing($page);
    assertModelMissing($photo->model);
    assertModelMissing($photo);
});

it('never deletes or hides the pages that the site is built on', function (string $slug) {
    fakePhotoDisks();
    seed(SiteContentSeeder::class);
    signIn();
    $page = Page::firstWhere('slug', $slug);

    Livewire::test(PageEditor::class, ['page' => $page])->set('is_visible', false)->call('save')->call('delete')->assertForbidden();

    expect($page->refresh()->is_visible)->toBeTrue();
})->with(['portfolio', 'news', 'contact-me']);
