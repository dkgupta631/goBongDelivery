<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

/**
 * Loads database/data/records.json (made by `php artisan records:export`) into a new, empty
 * database, keeping every id and password. A database that already has users is left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('users')->exists()) {
            return;
        }

        $records = json_decode(File::get(database_path('data/records.json')), true, flags: JSON_THROW_ON_ERROR);

        Schema::withoutForeignKeyConstraints(fn () => DB::transaction(function () use ($records) {
            // create_languages_table adds default rows; the exported ones replace them.
            DB::table('languages')->delete();

            foreach ($records as $table => $rows) {
                foreach (array_chunk($rows, 100) as $chunk) {
                    DB::table($table)->insert($chunk);
                }
            }
        }));
    }

    public function down(): void
    {
        // Deliberately empty: rolling back must not delete live records.
    }
};
