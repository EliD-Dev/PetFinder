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
        Schema::create('adoption_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('animal_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['pending', 'reviewing', 'approved', 'rejected', 'cancelled'])->default('pending');
            $table->text('motivation');
            $table->text('living_situation')->nullable();
            $table->boolean('has_garden')->nullable();
            $table->boolean('has_other_pets')->nullable();
            $table->text('other_pets_description')->nullable();
            $table->boolean('has_children')->nullable();
            $table->text('experience_with_animals')->nullable();
            $table->string('housing_type')->nullable(); // apartment, house, farm
            $table->boolean('landlord_agreement')->nullable();
            $table->text('veterinarian_info')->nullable();
            $table->text('admin_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index(['animal_id', 'status']);
            $table->unique(['animal_id', 'user_id', 'status'], 'unique_pending_request');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adoption_requests');
    }
};
