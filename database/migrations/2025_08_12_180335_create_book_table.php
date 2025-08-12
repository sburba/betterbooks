<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement(<<<'EOD'
        CREATE TABLE book
        (
            id INTEGER PRIMARY_KEY,
            title text NOT NULL,
            isbn TEXT NOT NULL UNIQUE,
            price_min_fractional_monetary_unit INTEGER NOT NULL,
            price_unit TEXT CHECK ( price_unit in ('GBP', 'USD') ) NOT NULL,
            created_at TEXT DEFAULT(datetime('now')) NOT NULL,
            updated_at TEXT DEFAULT(datetime('now')) NOT NULL
        );
        EOD
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book');
    }
};
