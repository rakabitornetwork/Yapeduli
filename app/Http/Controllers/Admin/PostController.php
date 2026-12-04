<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PostStatus;
use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::enum(PostStatus::class)],
        ]);

        $posts = Post::query()
            ->with('category')
            ->when($filters['search'] ?? null, fn ($query, string $search) => $query->where('title', 'like', "%{$search}%"))
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->latest('published_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.posts.index', ['posts' => $posts, 'filters' => $filters]);
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post(['status' => PostStatus::Draft, 'published_at' => now()]),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        Post::query()->create([
            ...$this->postAttributes($request),
            'user_id' => $request->user()->id,
            'cover_image' => $this->syncImage($request, 'cover_image', 'posts'),
        ]);

        return redirect()->route('admin.posts.index')->with('status', 'Artikel berhasil disimpan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', [
            'post' => $post,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $post->update([
            ...$this->postAttributes($request),
            'cover_image' => $this->syncImage($request, 'cover_image', 'posts', $post->cover_image),
        ]);

        return redirect()->route('admin.posts.index')->with('status', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->deleteImage($post->cover_image);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', 'Artikel berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function postAttributes(PostRequest $request): array
    {
        $attributes = $request->safe()->except(['cover_image', 'remove_cover_image']);

        if ($attributes['status'] === PostStatus::Published->value && blank($attributes['published_at'] ?? null)) {
            $attributes['published_at'] = now();
        }

        return $attributes;
    }
}
