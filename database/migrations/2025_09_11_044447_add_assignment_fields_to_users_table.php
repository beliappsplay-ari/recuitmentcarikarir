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
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('assignment_date')->nullable()->after('ready_for_assignment');
            $table->unsignedBigInteger('assigned_by_company_id')->nullable()->after('assignment_date');
            
            $table->foreign('assigned_by_company_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['assigned_by_company_id']);
            $table->dropColumn(['assignment_date', 'assigned_by_company_id']);
        });
    }
};
