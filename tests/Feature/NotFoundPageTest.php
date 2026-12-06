<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotFoundPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_unknown_url_renders_the_custom_404_page_with_a_way_home(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Jalur ini belum ditanami')
            ->assertSee('images/errors/hutan.jpg', false)
            ->assertSee(route('home'), false);
    }
}
