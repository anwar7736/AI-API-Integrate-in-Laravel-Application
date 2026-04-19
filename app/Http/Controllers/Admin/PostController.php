<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('admin.posts.index', [
            'posts' => Post::query()
                ->latest('updated_at')
                ->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.create', [
            'post' => new Post(),
        ]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $post = Post::query()->create($this->validatedData($request));

        return redirect()
            ->route('admin.posts.edit', $post)
            ->with('status', 'Post created successfully.');
    }

    public function show(Post $post): RedirectResponse
    {
        return redirect()->route('admin.posts.edit', $post);
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', [
            'post' => $post,
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $post->update($this->validatedData($request, $post));

        return redirect()
            ->route('admin.posts.edit', $post)
            ->with('status', 'Post updated successfully.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Post deleted successfully.');
    }

    /**
     * @param  StorePostRequest|UpdatePostRequest  $request
     * @return array<string, mixed>
     */
    protected function validatedData(StorePostRequest|UpdatePostRequest $request, ?Post $post = null): array
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['slug'] ?: $data['title']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['user_id'] = $post?->user_id ?? $request->user()->id;

        return $data;
    }
}
