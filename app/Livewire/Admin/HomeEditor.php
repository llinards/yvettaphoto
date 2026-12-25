<?php

namespace App\Livewire\Admin;

use App\Enums\CoverTone;
use App\Livewire\Admin\Concerns\CleansInput;
use App\Models\Site;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Sākumlapa')]
class HomeEditor extends Component
{
    use CleansInput;

    public Site $site;

    public string $name = '';

    public ?string $intro = null;

    public CoverTone $cover_tone = CoverTone::Dark;

    public function mount(): void
    {
        $this->site = Site::current();
        $this->fill($this->site->only('name', 'intro', 'cover_tone'));
    }

    public function save(): void
    {
        $this->validate(['name' => ['required', 'string', 'max:255'], 'intro' => ['nullable', 'string', 'max:255']]);

        $this->site->update([
            'name' => trim($this->name),
            'intro' => $this->textOrNull($this->intro),
            'cover_tone' => $this->cover_tone,
        ]);

        Flux::toast('Sākumlapa saglabāta.', variant: 'success');
    }

    public function render(): View
    {
        return view('livewire.admin.home-editor');
    }
}
