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
        Schema::create('visitor_analytics', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45); // Support IPv6
            $table->string('user_agent')->nullable();
            $table->string('url', 500);
            $table->string('method', 10)->default('GET');
            $table->string('referer', 500)->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('username', 100)->default('Guest');
            $table->string('user_role', 50)->nullable();
            $table->string('session_id', 100)->nullable();
            $table->json('request_data')->nullable(); // Store POST data if needed
            $table->integer('response_status')->nullable();
            $table->string('country', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->timestamp('visited_at');
            $table->timestamps();

            // Indexes for better performance
            $table->index(['ip_address', 'visited_at']);
            $table->index(['user_id', 'visited_at']);
            $table->index(['username', 'visited_at']);
            $table->index('visited_at');
            
            // Foreign key constraint
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitor_analytics');
    }
};
