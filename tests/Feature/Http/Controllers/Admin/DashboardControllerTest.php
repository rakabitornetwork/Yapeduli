<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_renders_for_an_authenticated_admin_with_unread_messages(): void
    {
        ContactMessage::factory()->create(['name' => 'Pengirim Baru']);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pengirim Baru');
    }

    public function test_shows_a_quick_action_that_opens_the_new_article_form(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Aksi Cepat')
            ->assertSee('Tulis Artikel Baru')
            ->assertSee(route('admin.posts.create'), false);

        $this->actingAs($admin)->get(route('admin.posts.create'))->assertOk();
    }
}
