<?php

namespace Database\Factories;

use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Visit>
 */
class VisitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'visit_date' => now(Visit::TIMEZONE)->toDateString(),
            'visitor_hash' => hash('sha256', fake()->uuid()),
            'ip_address' => fake()->ipv4(),
            'device' => 'Ponsel',
            'os' => 'Android',
            'browser' => 'Chrome',
            'language' => 'id-ID',
            'user_agent' => fake()->userAgent(),
        ];
    }
}
