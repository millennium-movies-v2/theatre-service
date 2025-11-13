<?php

namespace Tests\Feature;

use App\Models\Auditorium\Auditorium;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RetrieveAuditoriumLayoutTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_that_get_auditorium_layout_returns_200_status_code(): void
    {
        $auditorium = Auditorium::factory()->create();

        $response = $this->get(route('auditoriums.show.layout', ['id' => $auditorium->id]));

        $response->assertStatus(200);
    }

    public function test_that_get_auditorium_layout_returns_404_status_code_when_auditorium_id_not_found()
    {
        $INVALID_ID = 'invalid_id';

        $response = $this->getJson(route('auditoriums.show.layout', ['id' => $INVALID_ID]));

        $response->assertStatus(404);
    }

    public function test_that_get_auditorium_layout_returns_correct_json_structure()
    {
        $auditorium = Auditorium::factory()->create();

        $response = $this->getJson(route('auditoriums.show.layout', ['id' => $auditorium->id]));

        $response->assertJsonStructure([
            'data' =>[
                'id',
                'name',
                'type',
                'layout'
            ]
        ]);
    }
}
