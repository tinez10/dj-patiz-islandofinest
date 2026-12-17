<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mixes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('type', 20)->default('audio');
            $table->string('genre');
            $table->unsignedSmallInteger('year');
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('media_url')->nullable();
            $table->string('duration')->nullable();
            $table->unsignedInteger('plays_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->date('released_at');
            $table->timestamps();

            $table->index(['type', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mixes');
    }
};
