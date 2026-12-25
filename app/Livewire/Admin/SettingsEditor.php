<?php

namespace App\Livewire\Admin;

use App\Enums\SiteText;
use App\Livewire\Admin\Concerns\CleansInput;
use App\Livewire\Admin\Concerns\EditsSiteTexts;
use App\Models\Site;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Iestatījumi')]
class SettingsEditor extends Component
{
    use CleansInput, EditsSiteTexts;

    public Site $site;

    public string $contact_email = '';

    public string $accent_color = '';

    public ?string $footer = null;

    public ?string $search_description = null;

    /** @var array<int, array{label: string, url: string}> */
    public array $links = [];

    public function mount(): void
    {
        $this->site = Site::current();
        $this->fill($this->site->only('contact_email', 'accent_color', 'footer', 'search_description'));
        $this->links = $this->site->links ?? [];
    }

    public function addLink(): void
    {
        $this->links[] = ['label' => '', 'url' => ''];
    }

    public function removeLink(int $index): void
    {
        unset($this->links[$index]);
        $this->links = array_values($this->links);
    }

    public function save(): void
    {
        $this->validate([
            'contact_email' => ['required', 'email', 'max:255'],
            'accent_color' => ['required', 'hex_color', 'size:7'],
            'footer' => ['nullable', 'string', 'max:2000'],
            'search_description' => ['nullable', 'string', 'max:300'],
            'links.*.label' => ['required', 'string', 'max:50'],
            'links.*.url' => ['required', 'url:http,https', 'max:255'],
            ...$this->siteTextRules(),
        ]);

        $this->site->update([
            'contact_email' => $this->contact_email,
            'accent_color' => $this->accent_color,
            'footer' => $this->textOrNull($this->footer),
            'search_description' => $this->textOrNull($this->search_description),
            'links' => array_map(fn (array $link): array => Arr::only($link, ['label', 'url']), $this->links),
        ]);

        $this->saveSiteTexts();

        Flux::toast('Iestatījumi saglabāti.', variant: 'success');
    }

    public function render(): View
    {
        return view('livewire.admin.settings-editor', ['texts' => $this->editableSiteTexts()]);
    }

    protected function editableSiteTexts(): array
    {
        return [SiteText::NotFoundTitle, SiteText::NotFoundText];
    }
}
