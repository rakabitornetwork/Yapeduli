<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $activeCategory = $request->filled('kategori')
            ? Category::query()->where('slug', $request->string('kategori'))->first()
            : null;

        $tag = $request->string('tag')->trim()->toString();

        $posts = Post::query()
            ->published()
            ->with('category')
            ->when($activeCategory, fn ($query, Category $category) => $query->whereBelongsTo($category))
            ->when($tag !== '', fn ($query) => $query->whereJsonContains('tags', $tag))
            ->paginate(9)
            ->withQueryString();

        return view('public.posts.index', [
            'posts' => $posts,
            'categories' => Category::query()
                ->whereHas('posts', fn ($query) => $query->published())
                ->orderBy('name')
                ->get(),
            'activeCategory' => $activeCategory,
            'activeTag' => $tag,
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->isPublished(), 404);

        $post->load('category');

        return view('public.posts.show', [
            'post' => $post,
            'relatedPosts' => Post::query()
                ->published()
                ->whereKeyNot($post->getKey())
                ->when($post->category_id, fn ($query) => $query->where('category_id', $post->category_id))
                ->limit(3)
                ->get(),
        ]);
    }
}
