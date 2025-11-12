<?php

namespace Database\Factories\Layout;

use App\Models\Layout\Layout;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Layout\Row>
 */
class RowFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'layout_id' => Layout::factory(),
            'label' => $this->faker->unique()->randomLetter(),
            'position' => $this->faker->unique()->numberBetween(1, 20),
        ];
    }

    public function forLayout(Layout $layout): self
    {
        return $this->state(fn () => ['layout_id' => $layout->id]);
    }
}
