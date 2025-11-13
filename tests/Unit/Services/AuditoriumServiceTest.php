<?php

namespace Tests\Unit\Services;

use App\Models\Auditorium\Auditorium;
use App\Repositories\Contracts\IAuditoriumRepo;
use App\Services\AuditoriumService;
use Mockery;
use PHPUnit\Framework\TestCase;

class AuditoriumServiceTest extends TestCase
{
    protected IAuditoriumRepo $auditoriumRepo;
    protected AuditoriumService $auditoriumService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->auditoriumRepo = Mockery::mock(IAuditoriumRepo::class);
        $this->auditoriumService = new AuditoriumService($this->auditoriumRepo);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_that_get_layout_by_id_returns_auditorium(): void
    {
        $auditoriumMock = Mockery::mock(Auditorium::class);
        $this->auditoriumRepo->shouldReceive('findById')->andReturn($auditoriumMock);

        $result = $this->auditoriumService->getLayoutById(1);
        
        $this->assertEquals($auditoriumMock, $result);
    }
}
