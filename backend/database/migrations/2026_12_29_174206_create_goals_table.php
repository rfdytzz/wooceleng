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
        Schema::create('goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('thumbnail')->nullable();
            $table->string('title');
            $table->string('description')->nullable();
            $table->bigInteger('nominal')->default(0);
            $table->bigInteger('amount')->default(0);
            $table->bigInteger('target');
            $table->char('currency', 3)->default('IDR');
            $table->enum('frequency', ['daily', 'weekly', 'monthly'])->default('daily');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goals');
    }
};
