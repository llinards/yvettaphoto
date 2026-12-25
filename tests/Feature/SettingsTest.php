<?php

use App\Livewire\Admin\SettingsEditor;
use App\Models\Site;
use Livewire\Livewire;

use function Pest\Laravel\get;

it('shows visitors the changed footer, links and contact address', function () {
    signIn();

    Livewire::test(SettingsEditor::class)
        ->set('footer', 'All rights reserved by Iveta')
        ->set('contact_email', 'studio@example.com')
        ->set('accent_color', '#7a1f1f')
        ->set('links', [['label' => 'Old network', 'url' => 'https://old.example.com']])
        ->call('addLink')
        ->set('links.1', ['label' => 'Behance', 'url' => 'https://www.behance.net/yvetta'])
        ->call('removeLink', 0)
        ->call('save')
        ->assertHasNoErrors();

    get('/news')->assertSee('All rights reserved by Iveta')->assertSee('https://www.behance.net/yvetta')->assertDontSee('Old network');
    expect(Site::current())->contact_email->toBe('studio@example.com')->accent_color->toBe('#7a1f1f');
});

it('does not save settings that would break the site', function (string $field, mixed $value, string $errorField) {
    signIn();
    $before = Site::current()->refresh()->getAttributes();

    Livewire::test(SettingsEditor::class)->set($field, $value)->call('save')->assertHasErrors($errorField);

    expect(Site::current()->getAttributes())->toBe($before);
})->with([
    'no contact address' => ['contact_email', '', 'contact_email'],
    'not an address' => ['contact_email', 'iveta', 'contact_email'],
    'not a colour' => ['accent_color', 'red; }', 'accent_color'],
    'link that runs a script' => ['links', [['label' => 'Instagram', 'url' => 'javascript:alert(1)']], 'links.0.url'],
    'link without a name' => ['links', [['label' => '', 'url' => 'https://example.com']], 'links.0.label'],
]);
