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
        CREATE TABLE event
        (
            id   INTEGER PRIMARY KEY,
            name TEXT NOT NULL,
            severity CHECK ( severity IN ('LOW', 'MEDIUM', 'HIGH') ) NOT NULL
        )
        EOD
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
