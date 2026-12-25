<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class ExportRecords extends Command
{
    /** Framework tables whose rows only make sense on the machine that wrote them. */
    private const SKIP = [
        'cache', 'cache_locks', 'failed_jobs', 'job_batches', 'jobs',
        'migrations', 'password_reset_tokens', 'sessions',
    ];

    protected $signature = 'records:export';

    protected $description = 'Save all table records to database/data/records.json, which a migration loads into a new server';

    public function handle(): int
    {
        $records = [];
        $tables = array_column(Schema::getTables(DB::getDatabaseName()), 'name');

        foreach (array_diff($tables, self::SKIP) as $table) {
            $records[$table] = DB::table($table)->orderBy('id')->get()->all();
            $this->line($table.': '.count($records[$table]));
        }

        File::ensureDirectoryExists(database_path('data'));
        File::put(
            database_path('data/records.json'),
            json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)
        );

        return self::SUCCESS;
    }
}
