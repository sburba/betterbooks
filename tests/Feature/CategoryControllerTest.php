<?php

namespace Feature;

use Illuminate\Database\Connection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryControllerTest extends TestCase
{
    use RefreshDatabase;

    private Connection $db;

    public function setUp(): void
    {
        parent::setUp();

        $this->db = $this->app->make(Connection::class);
        $this->withHeader('API-Key', '1234');
        $this->seed();
    }

    public function testGetAllCategories() {
        $response = $this->get('/categories');
        $response->assertStatus(200);
        $response->assertJsonFragment(['categories' => ['PHP', 'Javascript', 'Linux']]);
    }
}
