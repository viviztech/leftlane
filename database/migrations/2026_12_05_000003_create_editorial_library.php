<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('editorial_terms', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 12);
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->unique(['kind', 'name']);
        });
        Schema::create('media_assets', function (Blueprint $table) {
            $table->id();
            $table->string('url')->unique();
            $table->string('alt');
            $table->string('caption')->nullable();
        });
        foreach (DB::table('stories')->lazyById() as $story) {
            foreach ([$story->approved, $story->working] as $snapshot) {
                $data=json_decode($snapshot ?? '{}', true);
                foreach (['author','section','topic'] as $kind) {
                    if (!empty($data[$kind])) DB::table('editorial_terms')->insertOrIgnore(['kind'=>$kind,'name'=>$data[$kind]]);
                }
                if (!empty($data['image'])) DB::table('media_assets')->insertOrIgnore(['url'=>$data['image'],'alt'=>$data['alt'] ?? '', 'caption'=>$data['credit'] ?? '']);
            }
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('media_assets');
        Schema::dropIfExists('editorial_terms');
    }
};
