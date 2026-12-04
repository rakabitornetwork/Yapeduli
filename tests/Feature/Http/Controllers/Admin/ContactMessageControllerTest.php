<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_viewing_a_message_marks_it_as_read(): void
    {
        $message = ContactMessage::factory()->create(['message' => 'Halo, saya ingin berdonasi.']);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.messages.show', $message))
            ->assertOk()
            ->assertSee('Halo, saya ingin berdonasi.');

        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_message_content_is_escaped(): void
    {
        $message = ContactMessage::factory()->create(['message' => '<script>alert("x")</script>']);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.messages.show', $message))
            ->assertDontSee('<script>alert("x")</script>', false)
            ->assertSee('&lt;script&gt;', false);
    }

    public function test_deletes_a_message(): void
    {
        $message = ContactMessage::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.messages.destroy', $message))
            ->assertRedirect(route('admin.messages.index'));

        $this->assertModelMissing($message);
    }
}
