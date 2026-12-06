<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LandingSectionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_updates_hero_about_lists_and_section_visibility(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.landing.update'), [
                'hero_title' => 'Rawat Bumi',
                'vision' => 'Visi baru',
                'missions' => ['Menanam pohon', '', 'Mengelola sampah'],
                'values' => [['title' => 'Gotong Royong', 'description' => 'Bersama'], ['title' => '', 'description' => '']],
                'legal_items' => [['label' => 'NIB', 'value' => '1011260071826']],
                'sections' => ['about' => '1', 'gallery' => '0'],
            ])
            ->assertRedirect(route('admin.landing.edit'))
            ->assertSessionHasNoErrors();

        $this->assertSame('Rawat Bumi', Setting::valueOf('hero_title'));
        $this->assertSame(['Menanam pohon', 'Mengelola sampah'], Setting::listOf('missions'));
        $this->assertSame([['title' => 'Gotong Royong', 'description' => 'Bersama']], Setting::listOf('values'));
        $this->assertSame([['label' => 'NIB', 'value' => '1011260071826']], Setting::listOf('legal_items'));
        $this->assertTrue(Setting::isSectionVisible('about'));
        $this->assertFalse(Setting::isSectionVisible('gallery'));
        $this->assertFalse(Setting::isSectionVisible('programs'));
    }

    public function test_edit_page_renders_the_current_missions(): void
    {
        Setting::putMany(['missions' => ['Misi pertama yang tersimpan']]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.landing.edit'))
            ->assertOk()
            ->assertSee('Misi pertama yang tersimpan');
    }

    public function test_uploads_replaces_and_removes_the_about_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)->put(route('admin.landing.update'), [
            'about_image' => UploadedFile::fake()->image('tentang.jpg', 1600, 900),
            'about_image_caption' => 'Kegiatan tanam pohon',
            'sections' => ['about' => '1'],
        ])->assertSessionHasNoErrors();

        $firstPath = Setting::valueOf('about_image');
        Storage::disk('public')->assertExists($firstPath);

        $this->get(route('home'))->assertSee('Kegiatan tanam pohon')->assertSee('storage/'.$firstPath, false);

        $this->actingAs($admin)->put(route('admin.landing.update'), [
            'about_image' => UploadedFile::fake()->image('baru.png', 1600, 900),
        ]);

        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists(Setting::valueOf('about_image'));

        $this->actingAs($admin)->put(route('admin.landing.update'), ['remove_about_image' => '1']);

        $this->assertNull(Setting::valueOf('about_image'));
    }

    public function test_rejects_an_about_image_that_is_not_an_image(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.landing.update'), ['about_image' => UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')])
            ->assertSessionHasErrors('about_image');
    }

    public function test_uploads_and_shows_the_history_image_beside_the_history_text(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())->put(route('admin.landing.update'), [
            'about_history' => 'Awal mula yayasan berdiri.',
            'about_history_image' => UploadedFile::fake()->image('sejarah.jpg', 1200, 900),
            'sections' => ['about' => '1'],
        ])->assertSessionHasNoErrors();

        $path = Setting::valueOf('about_history_image');
        Storage::disk('public')->assertExists($path);

        $this->get(route('home'))->assertSee('Awal mula yayasan berdiri.')->assertSee('storage/'.$path, false);
    }
}
