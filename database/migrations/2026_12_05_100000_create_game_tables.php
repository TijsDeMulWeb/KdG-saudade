<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('card_types', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('kind');
            $table->string('colour')->nullable();
            $table->unsignedTinyInteger('number')->nullable();
            $table->unsignedTinyInteger('copies');
        });

        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('host_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('winner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->unsignedTinyInteger('turn_seat')->nullable();
            $table->tinyInteger('direction')->default(1);
            $table->string('chosen_colour')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });

        Schema::create('game_players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('seat');
            $table->boolean('called_last')->default(false);
            $table->timestamps();

            $table->unique(['game_id', 'user_id']);
            $table->unique(['game_id', 'seat']);
        });

        // A card without a player is in the pile, or on the discard stack once discarded.
        Schema::create('game_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('card_type_id')->constrained();
            $table->foreignId('game_player_id')->nullable()->constrained()->cascadeOnDelete();
            $table->boolean('discarded')->default(false);
            $table->unsignedInteger('position');

            $table->index(['game_id', 'discarded', 'position']);
        });
    }
};
