<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invite_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
        });

        Schema::create('invites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('group_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('venue_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('event_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 100);
            $table->string('location', 160);
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at')->index();
            $table->string('note', 500)->nullable();
            $table->boolean('suggested')->default(false);
            $table->boolean('promoted')->default(false);
            $table->timestamps();
        });

        Schema::create('invitees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invite_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('invite_status_id')->constrained();
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamps();

            $table->unique(['invite_id', 'user_id']);
        });
    }
};
