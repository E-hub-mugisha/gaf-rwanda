<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

// Corrects the Threads link if the old address was saved in the admin settings.
return new class extends Migration
{
    public function up(): void
    {
        DB::table('site_settings')
            ->where('key', 'threads_url')
            ->where('value', 'https://thread.com/gafrwanda')
            ->update(['value' => 'https://www.threads.com/@gafrwanda']);

        Cache::forget('site_settings.all');
    }

    public function down(): void
    {
        // The old address was wrong, so there is nothing to restore.
    }
};
