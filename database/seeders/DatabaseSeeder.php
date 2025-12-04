<?php

namespace Database\Seeders;

use App\Models\Auditorium\Auditorium;
use App\Models\Layout\Layout;
use App\Models\Seat\Type;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $standardType = \App\Models\Auditorium\Type::factory()->create(['name' => 'Standard']);
        $vipType = \App\Models\Auditorium\Type::factory()->create(['name' => 'VIP']);

        $layout = Layout::factory()->create(['name' => 'Normal Layout']);

        Type::factory()->create([ 'name' => 'Regular']);
        Type::factory()->create([ 'name' => 'VIP']);

        Auditorium::factory()->create([
            'name' => 'Main Hall',
            'type_id' => $standardType->id,
            'layout_id' => $layout->id,
        ]);

        Auditorium::factory()->create([
            'name' => 'Left Hall',
            'type_id' => $vipType->id,
            'layout_id' => $layout->id,
        ]);
    }
}
