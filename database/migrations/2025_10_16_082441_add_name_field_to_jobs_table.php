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
        Schema::table('jobs', function (Blueprint $table) {
            $table->string('company_name')->nullable()->after('company_id');
        });
        
        // Populate existing jobs with company names
        \DB::statement("
            UPDATE jobs 
            SET company_name = (
                SELECT companies.name 
                FROM companies 
                WHERE companies.id = jobs.company_id
            )
        ");
        
        // Make company_name not nullable after population
        Schema::table('jobs', function (Blueprint $table) {
            $table->string('company_name')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropColumn('company_name');
        });
    }
};
