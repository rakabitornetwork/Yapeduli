<?php

namespace Database\Factories;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeamMember>
 */
class TeamMemberFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'position' => fake()->jobTitle(),
            'group' => fake()->randomElement(array_keys(TeamMember::GROUPS)),
            'bio' => null,
            'photo' => null,
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
