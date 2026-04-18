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
        Schema::create('likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_dog_id')->constrained('dogs')->onDelete('cascade');
            $table->foreignId('to_dog_id')->constrained('dogs')->onDelete('cascade');
            $table->boolean('is_mutual')->default(false); // вычисляемое поле для быстрых выборок
            $table->timestamps();
            $table->unique(['from_dog_id', 'to_dog_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};
