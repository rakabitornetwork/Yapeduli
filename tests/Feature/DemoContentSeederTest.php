<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Statistic;
use Database\Seeders\DemoContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DemoContentSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_statistics_and_published_posts_that_appear_on_the_landing_page(): void
    {
        $this->seed(DemoContentSeeder::class);

        $this->assertSame(4, Statistic::query()->visible()->count());
        $this->assertSame(6, Post::query()->published()->count());

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Angka yang Berbicara')
            ->assertSee('Pohon Ditanam')
            ->assertSee('Mengapa Mangrove Penting bagi Pesisir Kita');
    }

    public function test_running_the_seeder_twice_does_not_duplicate_records(): void
    {
        $this->seed(DemoContentSeeder::class);
        $this->seed(DemoContentSeeder::class);

        $this->assertSame(4, Statistic::query()->count());
        $this->assertSame(6, Post::query()->count());
    }

    public function test_default_seeder_does_not_create_demo_content(): void
    {
        $this->seed();

        $this->assertSame(0, Statistic::query()->count());
        $this->assertSame(0, Post::query()->count());
    }

    public function test_attaches_cover_photos_but_keeps_a_cover_changed_in_the_admin(): void
    {
        Storage::fake('public');

        $this->seed(DemoContentSeeder::class);

        $this->assertSame(0, Post::query()->whereNull('cover_image')->count());
        Storage::disk('public')->assertExists('posts/demo-mangrove.jpg');

        $mangrove = Post::query()->where('slug', 'mengapa-mangrove-penting-bagi-pesisir-kita')->firstOrFail();
        $mangrove->update(['cover_image' => 'posts/foto-asli.jpg']);

        $this->seed(DemoContentSeeder::class);

        $this->assertSame('posts/foto-asli.jpg', $mangrove->fresh()->cover_image);
    }
}
