<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('venue');
            $table->string('city')->default('Nairobi');
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->string('poster_image')->nullable();
            $table->decimal('ticket_price', 10, 2)->nullable();
            $table->string('ticket_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index('starts_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
