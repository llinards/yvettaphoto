<?php

namespace App\Livewire\Admin;

use App\Enums\PageType;
use App\Models\Page;
use App\Support\Reorder;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Lapas un izvēlne')]
class PageList extends Component
{
    public string $title = '';

    /**
     * A new page stays hidden until it has content.
     */
    public function create(): void
    {
        $this->validate(['title' => ['required', 'string', 'max:255']]);

        $page = (new Page)->forceFill(['type' => PageType::Content, 'title' => trim($this->title), 'is_visible' => false]);
        $page->save();

        $this->redirectRoute('admin.pages.edit', $page, navigate: true);
    }

    public function sort(int $id, int $index): void
    {
        $ids = Page::orderBy('position')->pluck('id');

        Page::putInOrder(Reorder::move($ids, $id, $index));

        Flux::toast('Secība saglabāta.', variant: 'success');
    }

    public function toggleMenu(int $id): void
    {
        $page = Page::findOrFail($id);

        $page->update(['is_in_menu' => ! $page->is_in_menu]);

        Flux::toast($page->is_in_menu ? 'Lapa pievienota izvēlnei.' : 'Lapa izņemta no izvēlnes.', variant: 'success');
    }

    public function render(): View
    {
        return view('livewire.admin.page-list', ['pages' => Page::orderBy('position')->get()]);
    }
}
