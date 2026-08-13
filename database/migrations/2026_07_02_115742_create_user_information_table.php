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
        Schema::create('user_info', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('firstname');
            $table->string('lastname');
            $table->string('age');
            $table->enum('gender', [
                'Male',
                'Female',
            ]);
            $table->string('profile_photo');
            $table->string('physique_photo')->nullable();

            $table->string('phone_number');

            $table->enum('body_type', [
                'Skinny',
                'Fat',
                'skinny_fat',
                'bulky'
            ]);

            $table->decimal('height',  5, 2);
            $table->decimal('weight',  5, 2);
            $table->decimal('body_fat',  5, 2);

            $table->enum('experience_type', [
                'Beginner',
                'Intermidiate',
                'Advanced'
            ]);

            $table->enum('activity_type', [
                'Beginner',
                'Intermidiate',
                'Advanced'
            ]);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_info');
    }
};
