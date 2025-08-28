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
        Schema::table('messengers', function (Blueprint $table) {
            // Add indexes for performance optimization
            $table->index(['to', 'read'], 'idx_messengers_to_read');
            $table->index(['from', 'to'], 'idx_messengers_from_to');
            $table->index('created_at', 'idx_messengers_created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messengers', function (Blueprint $table) {
            // Drop indexes
            $table->dropIndex('idx_messengers_to_read');
            $table->dropIndex('idx_messengers_from_to');
            $table->dropIndex('idx_messengers_created_at');
        });
    }
};
