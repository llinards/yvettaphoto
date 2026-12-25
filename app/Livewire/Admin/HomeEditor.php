<?php

namespace App\Livewire\Admin;

use App\Enums\CoverTone;
use App\Enums\SiteText;
use App\Livewire\Admin\Concerns\CleansInput;
use App\Livewire\Admin\Concerns\EditsSiteTexts;
use App\Models\Site;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Sākumlapa')]
class HomeEditor extends Component
{
    use CleansInput, EditsSiteTexts;

    public Site $site;

    public string $name = '';

    public ?string $intro = null;

    public ?string $search_description = null;

    public CoverTone $cover_tone = CoverTone::Dark;

    public function mount(): void
    {
        $this->site = Site::current();
        $this->fill($this->site->only('name', 'intro', 'search_description', 'cover_tone'));
    }

    public function save(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'intro' => ['nullable', 'string', 'max:255'],
            'search_description' => ['nullable', 'string', 'max:300'],
            ...$this->siteTextRules(),
        ]);

        $this->site->update([
            'name' => trim($this->name),
            'intro' => $this->textOrNull($this->intro),
            'search_description' => $this->textOrNull($this->search_description),
            'cover_tone' => $this->cover_tone,
        ]);

        $this->saveSiteTexts();

        Flux::toast('Sākumlapa saglabāta.', variant: 'success');
    }

    public function render(): View
    {
        return view('livewire.admin.home-editor', [
            'texts' => [SiteText::NewSeries, SiteText::AllSeries, SiteText::LatestNews],
            'searchTexts' => [SiteText::Profession],
        ]);
    }

    protected function editableSiteTexts(): array
    {
        return [SiteText::NewSeries, SiteText::AllSeries, SiteText::LatestNews, SiteText::Profession];
    }
}
