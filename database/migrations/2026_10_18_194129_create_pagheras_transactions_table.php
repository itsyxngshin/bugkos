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
        Schema::create('pagheras_transactions', function (Blueprint $table) {
                    $table->uuid('id')->primary();
                    $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();

                    // Categorize the transaction
                    $table->enum('type', ['earn', 'redeem', 'penalty', 'expired']);

                    // The point value (positive for earns, negative for redeems/penalties)
                    $table->integer('amount');

                    // Contextual tracking (e.g., "Attended CBEM General Assembly")
                    $table->string('description');

                    // Polymorphic/Foreign reference to the exact event, perk, or violation ID
                    $table->uuid('reference_id')->nullable();

                    // Expiration tracking (Only applicable to 'earn' types)
                    $table->timestamp('expires_at')->nullable();

                    // Append-only timestamp (Updated_at is intentionally omitted for security)
                    $table->timestamp('created_at')->useCurrent();
                });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagheras_transactions');
    }
};
