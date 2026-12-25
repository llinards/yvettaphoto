<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\CleansInput;
use App\Models\Series;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class SeriesEditor extends Component
{
    use CleansInput;

    public Series $series;

    public string $title = '';

    public ?string $title_lv = null;

    public ?string $description = null;

    public ?string $description_lv = null;

    public ?string $search_description = null;

    public bool $is_visible = true;

    public function mount(): void
    {
        $this->fill($this->series->only('title', 'title_lv', 'description', 'description_lv', 'search_description', 'is_visible'));
    }

    public function save(): void
    {
        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'title_lv' => ['nullable', 'string', 'max:255'],
            'search_description' => ['nullable', 'string', 'max:300'],
        ]);

        $this->series->update([
            'title' => trim($this->title),
            'title_lv' => $this->textOrNull($this->title_lv),
            'description' => $this->htmlOrNull($this->description),
            'description_lv' => $this->htmlOrNull($this->description_lv),
            'search_description' => $this->textOrNull($this->search_description),
            'is_visible' => $this->is_visible,
        ]);

        Flux::toast('Sērija saglabāta.', variant: 'success');
    }

    public function delete(): void
    {
        $this->series->delete();

        Flux::toast('Sērija un tās bildes izdzēstas.', variant: 'success');
        $this->redirectRoute('admin.series.index', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.admin.series-editor')->title($this->series->title);
    }
}
