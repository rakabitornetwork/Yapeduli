<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PartnerControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_a_partner_with_logo(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('admin.partners.store'), [
                'name' => 'Perhutani KPH Indramayu',
                'url' => 'https://www.perhutani.co.id',
                'logo' => UploadedFile::fake()->image('logo.png'),
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.partners.index'));

        $partner = Partner::query()->sole();
        $this->assertSame('Perhutani KPH Indramayu', $partner->name);
        Storage::disk('public')->assertExists($partner->logo);
    }

    public function test_rejects_an_svg_logo(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.partners.store'), [
                'name' => 'Mitra',
                'logo' => UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'),
            ])
            ->assertSessionHasErrors('logo');
    }
}
