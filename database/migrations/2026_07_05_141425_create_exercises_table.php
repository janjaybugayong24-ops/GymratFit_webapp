<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workout_plan_id')->constrained()->cascadeOnDelete();
            $table->string('exercise_name');
            $table->string('target_muscle');
            $table->enum('basic_muscles', [
                'Chest',
                'Back',
                'Shouder',
                'Bicep',
                'Traps',
                'Forearm',
                'Leg',
                'Abs'
            ])->nullable();

            $table->integer('sets');
            $table->integer('reps');
            $table->string('rest_time');
            $table->decimal('weight', 8, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exercise');
    }
};
