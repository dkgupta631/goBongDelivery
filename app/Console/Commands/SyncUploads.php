<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SyncUploads extends Command
{
    protected $signature = 'uploads:sync';

    protected $description = 'Copy the images in storage/app/public to the uploads bucket, skipping any already there';

    public function handle(): int
    {
        $disk = config('filesystems.uploads');

        if ($disk === 'public') {
            $this->info('Uploads already use the local public disk, nothing to copy.');

            return self::SUCCESS;
        }

        $source = Storage::disk('public');
        $target = Storage::disk($disk);
        $missing = array_diff($source->allFiles(), $target->allFiles());

        foreach ($missing as $path) {
            if (basename($path) === '.gitignore') {
                continue;
            }

            if (! $target->writeStream($path, $source->readStream($path))) {
                $this->error("Could not copy {$path} to the \"{$disk}\" disk.");

                return self::FAILURE;
            }
        }

        $this->info('Copied '.count($missing)." file(s) to the \"{$disk}\" disk.");

        return self::SUCCESS;
    }
}
