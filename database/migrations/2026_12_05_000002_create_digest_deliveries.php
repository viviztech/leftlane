<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('digest_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscriber_id')->constrained()->cascadeOnDelete();
            $table->string('edition', 64);
            $table->timestamp('claimed_at');
            $table->timestamp('sent_at')->nullable();
            $table->unique(['subscriber_id', 'edition']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('digest_deliveries');
    }
};
