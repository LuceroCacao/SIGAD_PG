<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AcademicRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seed_creates_relations(): void
    {
        $this->seed(\Database\Seeders\DemoAcademicSeeder::class);

        $course = Course::with('grade','teachers','students')->first();
        $this->assertNotNull($course);
        $this->assertNotNull($course->grade);
        $this->assertTrue($course->teachers->count() >= 1);
        $this->assertTrue($course->students->count() >= 1);
    }
}
