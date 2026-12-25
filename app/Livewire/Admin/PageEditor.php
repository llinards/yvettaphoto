<?php

namespace App\Livewire\Admin;

use App\Enums\PageType;
use App\Enums\SectionType;
use App\Enums\SiteText;
use App\Livewire\Admin\Concerns\CleansInput;
use App\Livewire\Admin\Concerns\EditsSiteTexts;
use App\Models\Page;
use App\Models\Section;
use App\Support\Reorder;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class PageEditor extends Component
{
    use CleansInput, EditsSiteTexts;

    public Page $page;

    public string $title = '';

    public ?string $menu_title = null;

    public ?string $search_description = null;

    public bool $is_visible = true;

    /** @var array<int, array{label: ?string, body: ?string, body_lv: ?string, is_visible: bool}> The texts of each section by its id. */
    public array $texts = [];

    public function mount(): void
    {
        $this->fill($this->page->only('title', 'menu_title', 'search_description', 'is_visible'));
        $this->page->sections->each($this->loadTexts(...));
    }

    public function save(): void
    {
        $this->store();

        Flux::toast('Lapa saglabāta.', variant: 'success');
    }

    /**
     * Adding, moving and deleting sections also saves the texts, so nothing typed before is lost.
     */
    public function addSection(string $type): void
    {
        abort_unless($this->page->type->hasSections(), 404);
        $this->store();

        $type = SectionType::from($type);
        $section = $this->page->sections()->create(['type' => $type, 'label' => $type === SectionType::ReadMore ? 'Read more' : null]);
        $this->loadTexts($section->refresh());

        Flux::toast('Sadaļa pievienota.', variant: 'success');
    }

    public function sort(int $id, int $index): void
    {
        $this->store();

        Section::putInOrder(Reorder::move($this->page->sections()->pluck('id'), $id, $index));

        Flux::toast('Secība saglabāta.', variant: 'success');
    }

    public function deleteSection(int $id): void
    {
        $this->store();

        $this->page->sections()->findOrFail($id)->delete();
        unset($this->texts[$id]);
        Flux::modals()->close();
        Flux::toast('Sadaļa izdzēsta.', variant: 'success');
    }

    public function delete(): void
    {
        abort_unless($this->page->type === PageType::Content, 403);

        $this->page->delete();

        Flux::toast('Lapa izdzēsta.', variant: 'success');
        $this->redirectRoute('admin.pages.index', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.admin.page-editor', [
            'sections' => $this->page->sections()->get(),
            'siteTextFields' => $this->editableSiteTexts(),
        ])->title($this->page->title);
    }

    protected function editableSiteTexts(): array
    {
        return match ($this->page->type) {
            PageType::Portfolio => [SiteText::NextSeries],
            PageType::News => [SiteText::ReadMore, SiteText::MoreNews],
            PageType::Contact => [SiteText::ContactOr, SiteText::ContactName, SiteText::ContactEmail, SiteText::ContactMessage, SiteText::ContactSend, SiteText::ContactThanks],
            default => [],
        };
    }

    private function store(): void
    {
        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'menu_title' => ['nullable', 'string', 'max:50'],
            'search_description' => ['nullable', 'string', 'max:300'],
            'texts.*.label' => ['nullable', 'string', 'max:50'],
            ...$this->siteTextRules(),
        ]);

        $this->page->update([
            'title' => trim($this->title),
            'menu_title' => $this->textOrNull($this->menu_title),
            'search_description' => $this->textOrNull($this->search_description),
            'is_visible' => $this->page->type !== PageType::Content || $this->is_visible,
        ]);

        $this->page->sections()->get()->each(fn (Section $section) => $section->update([
            'label' => $this->textOrNull($this->texts[$section->id]['label'] ?? null),
            'body' => $this->htmlOrNull($this->texts[$section->id]['body'] ?? null),
            'body_lv' => $this->htmlOrNull($this->texts[$section->id]['body_lv'] ?? null),
            'is_visible' => $this->texts[$section->id]['is_visible'] ?? true,
        ]));

        $this->saveSiteTexts();
    }

    private function loadTexts(Section $section): void
    {
        $this->texts[$section->id] = [
            'label' => $section->label,
            'body' => $section->body,
            'body_lv' => $section->body_lv,
            'is_visible' => $section->is_visible,
        ];
    }
}
