<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_only_published_posts(): void
    {
        Post::factory()->create(['title' => 'Artikel terbit']);
        Post::factory()->draft()->create(['title' => 'Artikel draft']);
        Post::factory()->scheduled()->create(['title' => 'Artikel terjadwal']);

        $this->get(route('posts.index'))
            ->assertOk()
            ->assertSee('Artikel terbit')
            ->assertDontSee('Artikel draft')
            ->assertDontSee('Artikel terjadwal');
    }

    public function test_index_filters_by_category(): void
    {
        $category = Category::factory()->create(['slug' => 'laporan-kegiatan']);
        Post::factory()->for($category)->create(['title' => 'Laporan tanam pohon']);
        Post::factory()->create(['title' => 'Berita umum']);

        $this->get(route('posts.index', ['kategori' => 'laporan-kegiatan']))
            ->assertOk()
            ->assertSee('Laporan tanam pohon')
            ->assertDontSee('Berita umum');
    }

    public function test_index_filters_by_tag(): void
    {
        Post::factory()->create(['title' => 'Mangrove Eretan', 'tags' => ['pesisir']]);
        Post::factory()->create(['title' => 'Bank sampah', 'tags' => ['sampah']]);

        $this->get(route('posts.index', ['tag' => 'pesisir']))
            ->assertOk()
            ->assertSee('Mangrove Eretan')
            ->assertDontSee('Bank sampah');
    }

    public function test_show_renders_a_published_post(): void
    {
        $post = Post::factory()->create(['title' => 'Aksi Bersih Pantai', 'content' => '<p>Isi lengkap artikel.</p>']);

        $this->get(route('posts.show', $post))
            ->assertOk()
            ->assertSee('Aksi Bersih Pantai')
            ->assertSee('<p>Isi lengkap artikel.</p>', false);
    }

    public function test_show_returns_404_for_draft_and_scheduled_posts(): void
    {
        $draft = Post::factory()->draft()->create();
        $scheduled = Post::factory()->scheduled()->create();

        $this->get(route('posts.show', $draft))->assertNotFound();
        $this->get(route('posts.show', $scheduled))->assertNotFound();
    }
}
