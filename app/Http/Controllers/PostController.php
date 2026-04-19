<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function home(): View
    {
        $featuredPost = Post::query()
            ->with('author')
            ->published()
            ->where('is_featured', true)
            ->latest('published_at')
            ->first();

        $latestPosts = Post::query()
            ->with('author')
            ->published()
            ->when($featuredPost, fn ($query) => $query->whereKeyNot($featuredPost->getKey()))
            ->latest('published_at')
            ->take(6)
            ->get();

        return view('welcome', [
            'featuredPost' => $featuredPost,
            'latestPosts' => $latestPosts,
            'stats' => [
                'posts' => Post::query()->published()->count(),
                'categories' => Post::query()->published()->distinct('category')->count('category'),
                'authors' => Post::query()->published()->distinct('user_id')->count('user_id'),
            ],
        ]);
    }

    public function index(): View
    {
        return view('posts.index', [
            'posts' => Post::query()
                ->with('author')
                ->published()
                ->latest('published_at')
                ->paginate(9),
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->published_at && $post->published_at->isPast(), 404);

        return view('posts.show', [
            'post' => $post->load('author'),
            'relatedPosts' => Post::query()
                ->with('author')
                ->published()
                ->where('category', $post->category)
                ->whereKeyNot($post->getKey())
                ->latest('published_at')
                ->take(3)
                ->get(),
        ]);
    }
}
