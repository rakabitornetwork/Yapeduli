<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
