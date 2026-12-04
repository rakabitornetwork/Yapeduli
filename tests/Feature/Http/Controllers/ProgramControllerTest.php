<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_renders_an_active_program_by_slug(): void
    {
        $program = Program::factory()->create(['title' => 'Bank Sampah', 'content' => '<p>Pemilahan sampah rumah tangga.</p>']);

        $this->get(route('programs.show', $program))
            ->assertOk()
            ->assertSee('Bank Sampah')
            ->assertSee('<p>Pemilahan sampah rumah tangga.</p>', false);
    }

    public function test_returns_404_for_an_inactive_program(): void
    {
        $program = Program::factory()->inactive()->create();

        $this->get(route('programs.show', $program))->assertNotFound();
    }
}
