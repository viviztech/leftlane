<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $episodes = json_decode(file_get_contents(database_path('episodes.json')), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($episodes) {
            foreach ($episodes as $episode) {
                DB::table('stories')
                    ->where('slug', $episode['video'])
                    ->where('approved->video', $episode['video'])
                    ->whereNull('user_id')
                    ->update(['published_at' => $episode['published_at']]);
            }
        });
    }

    public function down(): void
    {
        // The original import timestamps were placeholders and cannot be reconstructed.
    }
};
