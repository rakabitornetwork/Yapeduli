<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_a_category_and_rejects_a_duplicate_name(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('admin.categories.store'), ['name' => 'Laporan Kegiatan'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('categories', ['name' => 'Laporan Kegiatan', 'slug' => 'laporan-kegiatan']);

        $this->post(route('admin.categories.store'), ['name' => 'Laporan Kegiatan'])
            ->assertSessionHasErrors(['slug' => 'Kategori dengan nama tersebut sudah ada.']);
    }

    public function test_deleting_a_category_keeps_its_posts(): void
    {
        $category = Category::factory()->create();
        $post = Post::factory()->for($category)->create();

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertModelMissing($category);
        $this->assertNull($post->fresh()->category_id);
    }
}
