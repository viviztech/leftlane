<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_open_newsroom(): void
    {
        $editor = \App\Models\User::factory()->create(["role"=>"editor"]);
        $this->actingAs($editor)->get("/desk")->assertOk();
        $this->actingAs($editor)->get("/desk/edit")->assertOk();
    }

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
