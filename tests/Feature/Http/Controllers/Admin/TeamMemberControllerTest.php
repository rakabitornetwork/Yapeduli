<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamMemberControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_and_updates_a_team_member(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('admin.team-members.store'), ['name' => 'Wasim', 'position' => 'Wakil Ketua', 'group' => 'pengurus', 'is_active' => '1'])
            ->assertRedirect(route('admin.team-members.index'));
        $member = TeamMember::query()->sole();

        $this->put(route('admin.team-members.update', $member), ['name' => 'Wasim', 'position' => 'Ketua Bidang', 'group' => 'divisi', 'is_active' => '1'])
            ->assertRedirect(route('admin.team-members.index'));

        $this->assertSame('divisi', $member->fresh()->group);
        $this->assertSame('Ketua Bidang', $member->fresh()->position);
    }

    public function test_rejects_an_unknown_group(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.team-members.store'), ['name' => 'A', 'position' => 'B', 'group' => 'direksi'])
            ->assertSessionHasErrors('group');
    }
}
