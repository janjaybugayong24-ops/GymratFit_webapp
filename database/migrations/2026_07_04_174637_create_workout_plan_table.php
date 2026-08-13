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
        Schema::create('workout_plan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userInfo_id')->constrained()->cascadeOnDelete();
            $table->enum('workout_day', [
                'Monday',
                'Tuesday',
                'Wednesday',
                'Thursday',
                'Friday',
                'saturday',
                'sunday'
            ]);
            $table->integer('duration');
            $table->enum('plan_name', [
                'lean_Bulking',
                'dirty_Bulking',
                'cutting',
            ]);

            $table->enum('difficulty', [
                'Easy',
                'Medium',
                'Hard',
            ]);
            $table->enum('workout_location', [
                'Home',
                'Gym'
            ]);
            $table->text('tips')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workout_plan');
    }
};
