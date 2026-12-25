<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Support\Photos\TemporaryUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PostController extends Controller
{
    public function index(): View
    {
        return view('admin.posts.index', ['posts' => Post::latest('published_at')->get()]);
    }

    public function create(): View
    {
        return view('admin.posts.create');
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $photos = $request->collect('photos')->map(TemporaryUpload::path(...));
        $post = Post::create([...$request->safe(['title', 'body']), 'published_at' => now()]);
        $photos->each(fn (string $path) => $post->addPhoto($path));

        return to_route('admin.posts.index')->with('success', 'Ziņa pievienota!');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', ['post' => $post]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $photos = $request->collect('photos')->map(TemporaryUpload::path(...));
        $post->update($request->safe(['title', 'body']));
        $photos->each(fn (string $path) => $post->addPhoto($path));

        return to_route('admin.posts.index')->with('success', 'Ziņa atjaunota!');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return back()->with('success', 'Ziņa izdzēsta!');
    }
}
