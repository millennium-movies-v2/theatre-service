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

        $response = $this->get('/auditoriums/'.$auditorium->id.'/layout');

        $response->assertStatus(200);
    }
}
