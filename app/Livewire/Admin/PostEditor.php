<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\CleansInput;
use App\Models\Post;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Date;
use Livewire\Component;

class PostEditor extends Component
{
    use CleansInput;

    public Post $post;

    public string $title = '';

    public ?string $body = null;

    public ?string $date = null;

    public ?string $search_description = null;

    public bool $is_visible = true;

    public function mount(): void
    {
        $this->fill($this->post->only('title', 'body', 'search_description', 'is_visible'));
        $this->date = $this->post->published_at->toDateString();
    }

    public function save(): void
    {
        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date_format:Y-m-d'],
            'search_description' => ['nullable', 'string', 'max:300'],
        ]);

        $this->post->update([
            'title' => trim($this->title),
            'body' => $this->htmlOrNull($this->body) ?? '',
            'published_at' => Date::parse($this->date)->setTimeFrom($this->post->published_at),
            'search_description' => $this->textOrNull($this->search_description),
            'is_visible' => $this->is_visible,
        ]);

        Flux::toast('Ziņa saglabāta.', variant: 'success');
    }

    public function delete(): void
    {
        $this->post->delete();

        Flux::toast('Ziņa un tās bildes izdzēstas.', variant: 'success');
        $this->redirectRoute('admin.posts.index', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.admin.post-editor')->title($this->post->title);
    }
}
