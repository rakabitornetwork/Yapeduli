<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Enums\PostStatus;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_a_published_post_with_tags_cover_and_author(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $this->actingAs($user)
            ->post(route('admin.posts.store'), [
                'title' => 'Aksi Tanam 100 Pohon',
                'category_id' => $category->id,
                'content' => '<p>Isi</p>',
                'tags' => 'penghijauan, indramayu, penghijauan',
                'status' => 'published',
                'cover_image' => UploadedFile::fake()->image('cover.jpg'),
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->sole();
        $this->assertSame('aksi-tanam-100-pohon', $post->slug);
        $this->assertSame(['penghijauan', 'indramayu'], $post->tags);
        $this->assertSame(PostStatus::Published, $post->status);
        $this->assertNotNull($post->published_at);
        $this->assertTrue($post->author->is($user));
        Storage::disk('public')->assertExists($post->cover_image);
    }

    public function test_draft_post_is_not_public(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.posts.store'), ['title' => 'Draf Laporan', 'status' => 'draft'])
            ->assertSessionHasNoErrors();

        $this->get(route('posts.show', 'draf-laporan'))->assertNotFound();
    }

    public function test_rejects_an_unknown_status(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.posts.store'), ['title' => 'Judul', 'status' => 'archived'])
            ->assertSessionHasErrors('status');
    }

    public function test_index_filters_by_status(): void
    {
        Post::factory()->create(['title' => 'Sudah Terbit']);
        Post::factory()->draft()->create(['title' => 'Masih Draf']);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.posts.index', ['status' => 'draft']))
            ->assertOk()
            ->assertSee('Masih Draf')
            ->assertDontSee('Sudah Terbit');
    }
}
