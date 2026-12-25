<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;

/**
 * Copies the images committed in storage/app/public to the bucket. Does nothing locally.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (laravel_cloud() && config('filesystems.uploads') === 'public') {
            throw new RuntimeException(
                'No storage bucket found. Attach a public bucket to this environment as the default disk, then deploy again.'
            );
        }

        if (Artisan::call('uploads:sync') !== 0) {
            throw new RuntimeException(Artisan::output());
        }
    }

    public function down(): void
    {
        // Deliberately empty: rolling back must not delete live images.
    }
};
