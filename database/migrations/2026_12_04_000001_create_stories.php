<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users', fn(Blueprint $t) => $t->string('role')->default('contributor'));
        Schema::create('stories', function(Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->foreignId('user_id')->nullable()->constrained();
            $t->json('working');
            $t->json('approved')->nullable();
            $t->timestamp('published_at')->nullable()->index();
            $t->string('status')->default('draft');
            $t->boolean('lead')->default(false);
            $t->timestamps();
        });
        Schema::create('revisions', function(Blueprint $t) {
            $t->id(); $t->foreignId('story_id')->constrained(); $t->json('content'); $t->foreignId('user_id')->constrained(); $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('revisions'); Schema::dropIfExists('stories');
        Schema::table('users', fn(Blueprint $t) => $t->dropColumn('role'));
    }
};
