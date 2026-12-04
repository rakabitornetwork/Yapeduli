<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_message_is_stored_and_redirects_to_contact_section(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phone' => '081234567890',
            'subject' => 'Ingin menjadi relawan',
            'message' => 'Saya ingin ikut kegiatan penanaman pohon.',
        ]);

        $response->assertRedirect(route('home').'#kontak')->assertSessionHas('contact_status');
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'subject' => 'Ingin menjadi relawan',
            'read_at' => null,
        ]);
    }

    public function test_rejects_missing_required_fields_with_indonesian_messages(): void
    {
        $this->post(route('contact.store'), [])
            ->assertSessionHasErrors([
                'name' => 'Nama wajib diisi.',
                'email' => 'Email wajib diisi.',
                'message' => 'Pesan wajib diisi.',
            ]);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_rejects_submissions_that_fill_the_honeypot_field(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'message' => 'Spam',
            'website' => 'https://spam.example',
        ])->assertSessionHasErrors('website');

        $this->assertSame(0, ContactMessage::query()->count());
    }
}
