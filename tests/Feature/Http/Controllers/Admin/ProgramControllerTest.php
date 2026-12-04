<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_a_program_with_generated_slug_and_image(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('admin.programs.store'), [
                'title' => 'Bank Sampah Desa',
                'summary' => 'Ringkasan',
                'content' => '<p>Konten</p>',
                'icon' => 'recycle',
                'sort_order' => 3,
                'is_active' => '1',
                'image' => UploadedFile::fake()->image('program.jpg'),
            ])
            ->assertRedirect(route('admin.programs.index'));

        $program = Program::query()->sole();
        $this->assertSame('bank-sampah-desa', $program->slug);
        $this->assertSame(3, $program->sort_order);
        $this->assertTrue($program->is_active);
        Storage::disk('public')->assertExists($program->image);
    }

    public function test_rejects_a_duplicate_slug(): void
    {
        Program::factory()->create(['slug' => 'penghijauan']);

        $this->actingAs(User::factory()->create())
            ->post(route('admin.programs.store'), ['title' => 'Penghijauan'])
            ->assertSessionHasErrors('slug');
    }

    public function test_update_keeps_its_own_slug_and_can_hide_the_program(): void
    {
        $program = Program::factory()->create(['title' => 'Penghijauan', 'slug' => 'penghijauan']);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.programs.update', $program), ['title' => 'Penghijauan', 'slug' => 'penghijauan'])
            ->assertSessionHasNoErrors();

        $this->assertFalse($program->fresh()->is_active);
    }

    public function test_delete_removes_the_program_and_its_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('programs/a.jpg', 'image');
        $program = Program::factory()->create(['image' => 'programs/a.jpg']);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.programs.destroy', $program))
            ->assertRedirect(route('admin.programs.index'));

        $this->assertModelMissing($program);
        Storage::disk('public')->assertMissing('programs/a.jpg');
    }
}
