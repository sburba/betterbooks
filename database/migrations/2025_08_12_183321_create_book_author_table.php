<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        DB::statement(<<<'EOD'
            CREATE TABLE book_author (
                book_id INTEGER,
                author_id INTEGER,
                PRIMARY KEY(book_id, author_id)
            )
            EOD
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_author');
    }
};
