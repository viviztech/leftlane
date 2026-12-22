<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->boolean('active')->default(true));
        Schema::table('stories', fn (Blueprint $table) => $table->softDeletes());
    }

    public function down(): void
    {
        Schema::table('stories', fn (Blueprint $table) => $table->dropSoftDeletes());
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('active'));
    }
};
