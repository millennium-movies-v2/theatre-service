<?php

namespace Database\Factories\Auditorium;

use App\Models\Auditorium\Type;
use App\Models\Layout\Layout;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Auditorium\Auditorium>
 */
class AuditoriumFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type_id' => Type::factory(),
            'layout_id' => Layout::factory(),
            'name' => $this->faker->unique()->word(),
        ];
    }
}
