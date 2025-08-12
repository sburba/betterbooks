<?php

namespace Feature;

use Illuminate\Database\Connection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookControllerTest extends TestCase
{
    use RefreshDatabase;

    private Connection $db;

    public function setUp(): void {
        parent::setUp();

        $this->db = $this->app->make(Connection::class);
        $this->withHeader('API-Key', '1234');
        $this->seed();
    }

    public function test_filter_by_author() {
        $response = $this->call('GET', '/isbns', ['author' => 'Robin Nixon']);

        $response->assertStatus(200);
        $response->assertJsonFragment(['isbns' => ['978-1491918661', '978-0596804848']]);
    }

    public function test_filter_by_category() {
        $response = $this->call('GET', '/isbns', ['category' => 'Linux']);
        $response->assertStatus(200);
        $response->assertJsonFragment(['isbns' => ['978-0596804848', '978-1118999875']]);
    }

    public function test_filter_by_author_and_category() {
        $response = $this->call('GET', '/isbns', ['author' => 'Robin Nixon', 'category' => 'Linux']);
        $response->assertStatus(200);
        $response->assertJsonFragment(['isbns' => ['978-0596804848']]);
    }
}
