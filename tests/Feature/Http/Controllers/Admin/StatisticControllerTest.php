<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\Statistic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatisticControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_updates_and_deletes_a_statistic(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('admin.statistics.store'), ['label' => 'Pohon ditanam', 'value' => '500', 'suffix' => '+', 'is_active' => '1'])
            ->assertRedirect(route('admin.statistics.index'));
        $statistic = Statistic::query()->sole();
        $this->assertSame('Pohon ditanam', $statistic->label);

        $this->put(route('admin.statistics.update', $statistic), ['label' => 'Pohon ditanam', 'value' => '750'])
            ->assertRedirect(route('admin.statistics.index'));
        $this->assertSame('750', $statistic->fresh()->value);
        $this->assertFalse($statistic->fresh()->is_active);

        $this->delete(route('admin.statistics.destroy', $statistic))->assertRedirect(route('admin.statistics.index'));
        $this->assertModelMissing($statistic);
    }

    public function test_rejects_a_statistic_without_label_and_value(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.statistics.store'), [])
            ->assertSessionHasErrors(['label', 'value']);
    }
}
