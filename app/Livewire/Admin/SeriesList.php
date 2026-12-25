<?php

namespace App\Livewire\Admin;

use App\Models\Series;
use App\Support\Reorder;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Portfolio')]
class SeriesList extends Component
{
    public string $title = '';

    /**
     * A new series stays hidden until its photos and texts are ready.
     */
    public function create(): void
    {
        $this->validate(['title' => ['required', 'string', 'max:255']]);

        $series = Series::create(['title' => trim($this->title), 'is_visible' => false]);

        $this->redirectRoute('admin.series.edit', $series, navigate: true);
    }

    /**
     * The list starts with the highest position, so the order is stored from the bottom up.
     */
    public function sort(int $id, int $index): void
    {
        $ids = Series::orderByDesc('position')->pluck('id');

        Series::putInOrder(Reorder::move($ids, $id, $index)->reverse());

        Flux::toast('Secība saglabāta.', variant: 'success');
    }

    public function render(): View
    {
        return view('livewire.admin.series-list', [
            'allSeries' => Series::with('cover')->withCount('photos')->orderByDesc('position')->get(),
        ]);
    }
}
