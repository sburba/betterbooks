<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::statement(<<<'EOD'
        INSERT INTO book(id, isbn, title, price_min_fractional_monetary_unit, price_unit) VALUES
            (1, '978-1491918661', 'Learning PHP, MySQL & JavaScript: With jQuery, CSS & HTML5', 999, 'GBP'),
            (2, '978-0596804848', 'Ubuntu: Up and Running: A Power User’s Desktop Guide', 1299, 'GBP'),
            (3, '978-1118999875', 'Linux Bible', 1999, 'GBP'),
            (4, '978-0596517748', 'JavaScript: The Good Parts', 899, 'GBP')
        EOD);

        DB::statement(<<<'EOD'
        INSERT INTO author(id, name) VALUES
            (1, 'Robin Nixon'),
            (2, 'Christopher Negus'),
            (3, 'Douglas Crockford')
        EOD);

        DB::statement(<<<'EOD'
        INSERT INTO book_author (book_id, author_id) VALUES
        (1, 1),
        (2, 1),
        (3, 2),
        (4, 3)
        EOD);

        DB::statement(<<<'EOD'
        INSERT INTO category(id, name) VALUES
        (1, 'PHP'),
        (2, 'Javascript'),
        (3, 'Linux')
        EOD);

        DB::statement(<<<'EOD'
        INSERT INTO book_category (book_id, category_id) VALUES
            (1, 1),
            (1, 2),
            (2, 3),
            (3, 3),
            (4, 1)
        EOD);
    }
}
