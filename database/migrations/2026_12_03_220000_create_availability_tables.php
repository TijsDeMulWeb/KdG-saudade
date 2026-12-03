<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('time_slots', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->unsignedTinyInteger('starts_at_hour');
            $table->unsignedTinyInteger('ends_at_hour');
        });

        Schema::create('availability_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
        });

        Schema::create('availability_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->foreignId('time_slot_id')->constrained()->cascadeOnDelete();
            $table->foreignId('availability_status_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'date', 'time_slot_id']);
        });

        Schema::create('busy_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->timestamps();

            $table->index(['user_id', 'starts_at', 'ends_at']);
        });
    }
};
