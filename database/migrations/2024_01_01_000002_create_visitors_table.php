<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45)->nullable();
            $table->string('city', 255)->default('Unknown');
            $table->string('country', 255)->default('Unknown');
            $table->string('device', 255)->default('Unknown');
            $table->text('user_agent')->nullable();
            $table->dateTime('visited_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
