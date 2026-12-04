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
}
