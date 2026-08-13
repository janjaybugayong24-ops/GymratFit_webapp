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
        Schema::create('fitness_goal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userInfo_Id')->constrained();
            $table->enum('goal', [
                'lose_weight',
                'gain_weight',
                'gain_muscle',
                'maintain_weight',
                'strength'
            ]);
            $table->text('reason');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fitness_goal');
    }
};
