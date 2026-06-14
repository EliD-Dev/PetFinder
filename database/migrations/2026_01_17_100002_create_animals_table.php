<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('animals', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('slug')->unique();
            $table->enum('species', ['dog', 'cat', 'bird', 'rabbit', 'rodent', 'reptile', 'other']);
            $table->string('breed')->nullable();
            $table->enum('gender', ['male', 'female', 'unknown'])->default('unknown');
            $table->string('age_category')->nullable(); // puppy, young, adult, senior
            $table->integer('age_years')->nullable();
            $table->integer('age_months')->nullable();
            $table->string('color')->nullable();
            $table->string('size')->nullable(); // small, medium, large
            $table->decimal('weight', 5, 2)->nullable();
            $table->text('description')->nullable();
            $table->text('distinctive_features')->nullable();
            $table->enum('status', ['lost', 'found', 'adoptable', 'adopted', 'reunited'])->default('adoptable');
            $table->boolean('is_sterilized')->nullable();
            $table->boolean('is_vaccinated')->nullable();
            $table->boolean('is_microchipped')->nullable();
            $table->string('microchip_number')->nullable();
            $table->json('photos')->nullable();
            $table->string('primary_photo')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('location_description')->nullable();
            $table->foreignId('shelter_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('found_at')->nullable();
            $table->timestamp('lost_at')->nullable();
            $table->timestamp('adopted_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('species');
            $table->index('status');
            $table->index(['latitude', 'longitude']);
            $table->index('shelter_id');
            $table->fullText(['name', 'description', 'breed', 'color']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};
