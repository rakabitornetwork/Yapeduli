<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\GalleryItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryItemControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_multi_upload_creates_one_item_per_photo(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('admin.gallery.store'), [
                'images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg'), UploadedFile::fake()->image('c.png')],
                'category' => 'Penghijauan',
                'caption' => 'Penanaman bersama warga',
            ])
            ->assertRedirect(route('admin.gallery.index'));

        $items = GalleryItem::all();
        $this->assertCount(3, $items);
        $this->assertSame(['Penghijauan'], $items->pluck('category')->unique()->values()->all());
        $items->each(fn (GalleryItem $item) => Storage::disk('public')->assertExists($item->image));
    }

    public function test_rejects_non_image_files(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.gallery.store'), ['images' => [UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf')]])
            ->assertSessionHasErrors('images.0');

        $this->assertDatabaseCount('gallery_items', 0);
    }

    public function test_delete_removes_the_photo_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('gallery/a.jpg', 'image');
        $item = GalleryItem::factory()->create(['image' => 'gallery/a.jpg']);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.gallery.destroy', $item))
            ->assertRedirect();

        $this->assertModelMissing($item);
        Storage::disk('public')->assertMissing('gallery/a.jpg');
    }
}
