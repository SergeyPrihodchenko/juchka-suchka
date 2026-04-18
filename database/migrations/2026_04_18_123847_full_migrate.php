<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Проверяем, существует ли таблица, прежде чем создавать
        if (!Schema::hasTable('dogs')) {
            Schema::create('dogs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('name');
                $table->enum('gender', ['male', 'female']);
                $table->string('breed');
                $table->date('birth_date');
                $table->string('city');
                $table->decimal('weight', 5, 2);
                $table->text('description');
                $table->string('owner_phone')->nullable();
                $table->string('owner_email')->nullable();
                $table->boolean('show_contacts_immediately')->default(false);
                $table->boolean('is_active')->default(true);
                $table->boolean('has_vaccinations')->default(false);
                $table->boolean('has_chip')->default(false);
                $table->string('pedigree')->nullable();
                $table->string('health_certificate')->nullable();
                $table->date('heat_start_date')->nullable();
                $table->date('heat_end_date')->nullable();
                $table->integer('views_count')->default(0);
                $table->timestamps();
                
                $table->index(['gender', 'breed', 'city']);
                $table->index('is_active');
            });
        }
        
        if (!Schema::hasTable('likes')) {
            Schema::create('likes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('from_dog_id')->constrained('dogs')->onDelete('cascade');
                $table->foreignId('to_dog_id')->constrained('dogs')->onDelete('cascade');
                $table->boolean('is_mutual')->default(false);
                $table->timestamp('viewed_at')->nullable();
                $table->timestamps();
                
                $table->unique(['from_dog_id', 'to_dog_id']);
                $table->index(['to_dog_id', 'is_mutual']);
            });
        }
        
        // Другие таблицы с проверкой
        if (!Schema::hasTable('messages')) {
            Schema::create('messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('from_dog_id')->constrained('dogs')->onDelete('cascade');
                $table->foreignId('to_dog_id')->constrained('dogs')->onDelete('cascade');
                $table->text('message');
                $table->boolean('is_read')->default(false);
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }
        
        if (!Schema::hasTable('favorites')) {
            Schema::create('favorites', function (Blueprint $table) {
                $table->id();
                $table->foreignId('dog_id')->constrained('dogs')->onDelete('cascade');
                $table->foreignId('favorite_dog_id')->constrained('dogs')->onDelete('cascade');
                $table->timestamps();
                $table->unique(['dog_id', 'favorite_dog_id']);
            });
        }
        
        if (!Schema::hasTable('reports')) {
            Schema::create('reports', function (Blueprint $table) {
                $table->id();
                $table->foreignId('reporter_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('reported_dog_id')->constrained('dogs')->onDelete('cascade');
                $table->string('reason');
                $table->text('description')->nullable();
                $table->enum('status', ['pending', 'resolved', 'rejected'])->default('pending');
                $table->foreignId('resolved_by')->nullable()->constrained('users');
                $table->timestamp('resolved_at')->nullable();
                $table->text('resolution_note')->nullable();
                $table->timestamps();
            });
        }
        
        if (!Schema::hasTable('breeds')) {
            Schema::create('breeds', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->string('group')->nullable();
                $table->string('size')->nullable();
                $table->text('description')->nullable();
                $table->string('origin')->nullable();
                $table->string('image_url')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('breeds');
        Schema::dropIfExists('reports');
        Schema::dropIfExists('favorites');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('likes');
        Schema::dropIfExists('dogs');
    }
};