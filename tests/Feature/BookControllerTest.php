<?php

namespace Feature;

use Illuminate\Database\Connection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookControllerTest extends TestCase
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

    public function test_filter_by_author()
    {
        $response = $this->call('GET', '/books', ['author' => 'Robin Nixon']);

        $response->assertStatus(200);
        $response->assertJsonFragment(['isbns' => ['978-1491918661', '978-0596804848']]);
    }

    public function test_filter_by_category()
    {
        $response = $this->call('GET', '/books', ['category' => 'Linux']);
        $response->assertStatus(200);
        $response->assertJsonFragment(['isbns' => ['978-0596804848', '978-1118999875']]);
    }

    public function test_filter_by_author_and_category()
    {
        $response = $this->call('GET', '/books', ['author' => 'Robin Nixon', 'category' => 'Linux']);
        $response->assertStatus(200);
        $response->assertJsonFragment(['isbns' => ['978-0596804848']]);
    }

    public function test_create_book()
    {
        $response = $this->postJson('/book', [
            'isbn' => '978-1491905012',
            'title' => 'Modern PHP: New Features and Good Practices',
            'author_name' => 'Josh Lockhart',
            'category_name' => 'PHP',
            'price' => '18.99 GBP'
        ]);

        $response->assertStatus(201);
        $response->assertJsonFragment(['book' => [
            'isbn' => '978-1491905012',
            'title' => 'Modern PHP: New Features and Good Practices',
            'author_names' => ['Josh Lockhart'],
            'category_names' => ['PHP'],
            'price_unit' => 'GBP',
            'price_min_fractional_monetary_unit' => 1899
            ]
        ]);
    }

    public function test_create_book_invalid_isbn()
    {
        $response = $this->postJson('/book', [
            'isbn' => '978-INVALID-ISBN-1491905012',
            'title' => 'Modern PHP: New Features and Good Practices',
            'author_name' => 'Josh Lockhart',
            'category_name' => 'PHP',
            'price' => '18.99 GBP'
        ]);

        $response->assertStatus(422);
    }
}
