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
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            // need more dates or other info?
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('return_date')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_complete')->default(false);
            // TO DO 
            // invoices reference contracts and rentals without foreign keys, while deleting a contract cascades into its rentals
            // add restrictive invoice foreign keys and return a clear error when deleting referenced contracts or rentals
            $table->foreignUuid('contract_uuid')->constrained('contracts', 'uuid')->onDelete('cascade');
            $table->foreignUuid('user_uuid')->constrained('users', 'uuid')->onDelete('cascade');
            $table->uuid('uuid')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
