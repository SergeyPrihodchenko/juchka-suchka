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
        Schema::create('dogs', function (Blueprint $table) {
            $table->id();
            $table->string('name');               // Кличка
            $table->enum('gender', ['male', 'female']);
            $table->string('breed');              // Порода
            $table->date('birth_date');
            $table->string('city');
            $table->decimal('weight', 5, 2);      // Вес (кг)
            $table->text('description');          // О себе, здоровье, прививки
            $table->boolean('show_contacts_immediately')->default(false); // сразу показать телефон/email?
            $table->string('owner_phone')->nullable();
            $table->string('owner_email')->nullable();
            $table->foreignId('user_id')->constrained(); // владелец (человек)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dogs');
    }
};
