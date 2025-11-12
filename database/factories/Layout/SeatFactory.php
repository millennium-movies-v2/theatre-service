<?php

namespace Database\Factories\Layout;

use App\Models\Auditorium\Type;
use App\Models\Layout\Row;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Layout\Seat>
 */
class SeatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'row_id' => Row::factory(),
            'type_id' => Type::factory(),
            'label' => $this->faker->unique()->bothify('A##'),
            'position' => $this->faker->unique()->numberBetween(1, 20),
        ];
    }

    public function forRow(Row $row): self
    {
        return $this->state(fn () => [
            'row_id' => $row->id,
            'label' => $row->label . $this->faker->unique()->numberBetween(1, 20),
        ]);
    }
}
