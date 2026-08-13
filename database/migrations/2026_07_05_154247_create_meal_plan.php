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
        Schema::create('meal_plan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userInfo_id')->constrained()->cascadeOnDelete();
            $table->enum('meal_type', [
                'Breakfast',
                'Lunch',
                'Dinner',
                'Snack'
            ]);

            $table->integer('calories');
            $table->integer('protein');
            $table->integer('fats');
            $table->integer('carbs');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meal_plan');
    }
};
