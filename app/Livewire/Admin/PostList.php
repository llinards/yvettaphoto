<?php

namespace App\Livewire\Admin;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Ziņas')]
class PostList extends Component
{
    public string $title = '';

    /**
     * A new post stays hidden until its text and photos are ready.
     */
    public function create(): void
    {
        $this->validate(['title' => ['required', 'string', 'max:255']]);

        $post = Post::create(['title' => trim($this->title), 'body' => '', 'published_at' => now(), 'is_visible' => false]);

        $this->redirectRoute('admin.posts.edit', $post, navigate: true);
    }

    public function render(): View
    {
        return view('livewire.admin.post-list', [
            'posts' => Post::with('photos')->latest('published_at')->latest('id')->get(),
        ]);
    }
}
