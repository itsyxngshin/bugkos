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
        Schema::create('profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();

            // Restored split names
            $table->string('first_name');
            $table->string('last_name');
            $table->string('slug');
            $table->date('birthday')->nullable();

            // College relationship (Nullable because non-BU individuals won't have one)
            $table->foreignId('college_id')->nullable()->constrained('colleges')->nullOnDelete();

            $table->string('industry')->nullable();
            $table->text('interests')->nullable(); // JSON casted
            $table->string('avatar_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
