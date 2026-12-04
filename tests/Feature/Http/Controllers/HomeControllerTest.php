<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\GalleryItem;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Program;
use App\Models\Setting;
use App\Models\Statistic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_renders_with_no_content_and_hides_every_empty_section(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        foreach (['id="tentang"', 'id="dampak"', 'id="program"', 'id="berita"', 'id="galeri"', 'id="pengurus"', 'id="mitra"'] as $anchor) {
            $response->assertDontSee($anchor, false);
        }
        $response->assertDontSee('Lorem ipsum');
        $response->assertSee('id="kontak"', false);
    }

    public function test_renders_sections_that_have_content(): void
    {
        Setting::putMany(['vision' => 'Bumi lestari untuk semua.']);
        Statistic::factory()->create(['label' => 'Pohon ditanam', 'value' => '1250']);
        Program::factory()->create(['title' => 'Penghijauan Desa']);
        Post::factory()->create(['title' => 'Aksi Bersih Pantai Eretan']);
        GalleryItem::factory()->create(['title' => 'Tanam Mangrove']);
        Partner::factory()->create(['name' => 'Perhutani KPH Indramayu']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Bumi lestari untuk semua.')
            ->assertSee('Pohon ditanam')
            ->assertSee('Penghijauan Desa')
            ->assertSee('Aksi Bersih Pantai Eretan')
            ->assertSee('Tanam Mangrove')
            ->assertSee('Perhutani KPH Indramayu');
    }

    public function test_does_not_render_inactive_drafted_or_scheduled_items(): void
    {
        Statistic::factory()->inactive()->create(['label' => 'Statistik tersembunyi']);
        Program::factory()->inactive()->create(['title' => 'Program nonaktif']);
        Post::factory()->draft()->create(['title' => 'Artikel draft']);
        Post::factory()->scheduled()->create(['title' => 'Artikel terjadwal']);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Statistik tersembunyi')
            ->assertDontSee('Program nonaktif')
            ->assertDontSee('Artikel draft')
            ->assertDontSee('Artikel terjadwal')
            ->assertDontSee('id="dampak"', false);
    }

    public function test_hides_a_section_switched_off_in_the_cms_even_when_it_has_content(): void
    {
        Program::factory()->create(['title' => 'Penghijauan Desa']);
        Setting::putMany(['section_programs_visible' => '0']);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Penghijauan Desa')
            ->assertDontSee('href="#program"', false);
    }

    public function test_renders_whatsapp_direct_chat_link_in_international_format(): void
    {
        Setting::putMany(['whatsapp' => '0813-1246-725']);

        $this->get(route('home'))->assertSee('https://wa.me/628131246725', false);
    }

    public function test_renders_bank_account_only_when_number_is_filled(): void
    {
        $this->get(route('home'))->assertDontSee('Rekening Resmi Yayasan');

        Setting::putMany(['bank_name' => 'BRI', 'bank_account_number' => '0123-01-000123-30-1']);

        $this->get(route('home'))->assertSee('Rekening Resmi Yayasan')->assertSee('0123-01-000123-30-1');
    }
}
