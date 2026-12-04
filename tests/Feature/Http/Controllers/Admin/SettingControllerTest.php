<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_updates_identity_contact_social_and_bank_settings(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update'), [
                'site_name' => 'Yayasan Uji',
                'email' => 'kontak@example.com',
                'whatsapp' => '08131246725',
                'social_instagram' => 'https://instagram.com/yayasan-uji',
                'bank_name' => 'BRI',
                'bank_account_number' => '1234567890',
                'logo' => UploadedFile::fake()->image('logo.png', 200, 200),
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHasNoErrors();

        $this->assertSame('Yayasan Uji', Setting::valueOf('site_name'));
        $this->assertSame('https://instagram.com/yayasan-uji', Setting::valueOf('social_instagram'));
        $this->assertSame('1234567890', Setting::valueOf('bank_account_number'));
        Storage::disk('public')->assertExists(Setting::valueOf('logo'));
    }

    public function test_extracts_the_src_when_a_full_google_maps_iframe_is_pasted(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update'), [
                'site_name' => 'Yayasan Uji',
                'map_embed_url' => '<iframe src="https://www.google.com/maps/embed?pb=abc&amp;z=1" width="600"></iframe>',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('https://www.google.com/maps/embed?pb=abc&z=1', Setting::valueOf('map_embed_url'));
    }

    public function test_removes_the_logo_when_requested(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('branding/old.png', 'image');
        Setting::putMany(['logo' => 'branding/old.png']);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update'), ['site_name' => 'Yayasan Uji', 'remove_logo' => '1'])
            ->assertSessionHasNoErrors();

        $this->assertNull(Setting::valueOf('logo'));
        Storage::disk('public')->assertMissing('branding/old.png');
    }

    public function test_rejects_a_missing_site_name_and_non_url_social_links(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update'), ['site_name' => '', 'social_facebook' => 'bukan-url'])
            ->assertSessionHasErrors(['site_name', 'social_facebook']);
    }
}
