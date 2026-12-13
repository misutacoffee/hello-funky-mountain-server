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
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('serial_number')->nullable();
            $table->string('type')->nullable();
            $table->text('description')->nullable();
            $table->text('note')->nullable(); // maybe delete notes all together and make a note table where you can link notes for multiple models in one table
            $table->string('rental_rate')->nullable();
            $table->string('rental_unit')->nullable();
            $table->string('status')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignUuid('user_uuid')->constrained('users', 'uuid')->onDelete('cascade');
            // TO DO 
            // cascade delete incorrect - should not cascade through deleting models on manufacturer delete 
            $table->foreignUuid('manufacturer_model_uuid')->constrained('manufacturer_models', 'uuid')->onDelete('cascade');
            $table->uuid('uuid')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};
